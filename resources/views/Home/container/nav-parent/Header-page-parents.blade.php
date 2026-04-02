<!--! ================================================================ !-->
<!--! [Start] Navigation Menu PARENT !-->
<!--! ================================================================ !-->
<nav class="nxl-navigation">
    <div class="navbar-wrapper">
        <div class="m-header">
            <a href="{{ route('dashboard.parent.dashboard') }}"
                class="b-brand d-flex align-items-center justify-content-center w-100"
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
                <!-- ========== DASHBOARD PARENT ========== -->
                <li class="nxl-item nxl-caption">
                    <label>Navigation Parent</label>
                </li>
                <li class="nxl-item nxl-hasmenu {{ request()->routeIs('dashboard.parent.dashboard') || request()->routeIs('dashboard.parent.profil') ? 'active' : '' }}">
                    <a href="javascript:void(0);" class="nxl-link">
                        <span class="nxl-micon"><i class="feather-airplay"></i></span>
                        <span class="nxl-mtext">Tableau de bord</span>
                        <span class="nxl-arrow"><i class="feather-chevron-right"></i></span>
                    </a>
                    <ul class="nxl-submenu">
                        <li class="nxl-item">
                            <a class="nxl-link" href="{{ route('accueil.index') }}">
                                <i class="feather-home me-2"></i> Accueil
                            </a>
                        </li>
                        <li class="nxl-item">
                            <a class="nxl-link" href="{{ route('dashboard.parent.dashboard') }}">
                                <i class="feather-grid me-2"></i> Tableau de bord
                            </a>
                        </li>
                        <li class="nxl-item">
                            <a class="nxl-link" href="{{ route('dashboard.parent.profil') }}">
                                <i class="feather-user me-2"></i> Mon profil
                            </a>
                        </li>
                    </ul>
                </li>

                <!-- ========== MES ENFANTS ========== -->
                <li class="nxl-item nxl-caption">
                    <label>Mes Enfants</label>
                </li>
                <li class="nxl-item nxl-hasmenu {{ request()->routeIs('dashboard.parent.enfants*') ? 'active' : '' }}">
                    <a href="javascript:void(0);" class="nxl-link">
                        <span class="nxl-micon"><i class="feather-users"></i></span>
                        <span class="nxl-mtext">Mes enfants</span>
                        <span class="nxl-arrow"><i class="feather-chevron-right"></i></span>
                    </a>
                    <ul class="nxl-submenu">
                        @php
                            use App\Models\Parents;
                            use App\Models\Utilisateur;

                            $authUser = Auth::user();
                            $parent = null;
                            $enfants = collect();

                            if ($authUser && method_exists($authUser, 'getAuthIdentifier')) {
                                $userId = $authUser->getAuthIdentifier();
                                $utilisateur = Utilisateur::with(['personne'])->find($userId);

                                if ($utilisateur && $utilisateur->personne) {
                                    $parent = Parents::where('personne_id', $utilisateur->personne->id)->first();

                                    if ($parent) {
                                        $enfants = $parent
                                            ->eleves()
                                            ->with(['personne', 'classe_actuelle.section', 'classe_actuelle.option'])
                                            ->get();
                                    }
                                }
                            }
                        @endphp
                        @forelse($enfants as $enfant)
                            @php
                                $classeComplet = $enfant->classe_actuelle->nom ?? 'N/A';
                                if ($enfant->classe_actuelle && $enfant->classe_actuelle->section) {
                                    $classeComplet .= ' ' . $enfant->classe_actuelle->section->nom_section;
                                }
                                if ($enfant->classe_actuelle && $enfant->classe_actuelle->section_lettre) {
                                    $classeComplet .= ' ' . $enfant->classe_actuelle->section_lettre;
                                }
                                if ($enfant->classe_actuelle && $enfant->classe_actuelle->option) {
                                    $classeComplet .= ' (' . $enfant->classe_actuelle->option->nom_option . ')';
                                }
                            @endphp
                            <li class="nxl-item">
                                <a class="nxl-link" href="{{ route('dashboard.parent.enfants') }}">
                                    <i class="feather-user me-2"></i>
                                    {{ $enfant->personne->nom_complet ?? 'Élève' }}
                                    <small class="text-muted d-block ms-3 mt-1">
                                        <i class="feather-book me-1 fs-10"></i>
                                        {{ $classeComplet }}
                                    </small>
                                </a>
                            </li>
                        @empty
                            <li class="nxl-item">
                                <span class="nxl-link text-muted">
                                    <i class="feather-info me-2"></i>Aucun enfant enregistré
                                </span>
                            </li>
                        @endforelse
                    </ul>
                </li>

                <!-- ========== SUIVI SCOLAIRE ========== -->
                <li class="nxl-item nxl-caption">
                    <label>Suivi Scolaire</label>
                </li>
                <li class="nxl-item nxl-hasmenu {{ request()->routeIs('dashboard.parent.notes*') ? 'active' : '' }}">
                    <a href="javascript:void(0);" class="nxl-link">
                        <span class="nxl-micon"><i class="feather-bar-chart-2"></i></span>
                        <span class="nxl-mtext">Notes</span>
                        <span class="nxl-arrow"><i class="feather-chevron-right"></i></span>
                    </a>
                    <ul class="nxl-submenu">
                        @php
                            $authUser = Auth::user();
                            $parent = null;
                            $enfants = collect();

                            if ($authUser && method_exists($authUser, 'getAuthIdentifier')) {
                                $userId = $authUser->getAuthIdentifier();
                                $utilisateur = \App\Models\Utilisateur::with(['personne'])->find($userId);

                                if ($utilisateur && $utilisateur->personne) {
                                    $parent = \App\Models\Parents::where('personne_id', $utilisateur->personne->id)->first();

                                    if ($parent) {
                                        $enfants = $parent
                                            ->eleves()
                                            ->with(['personne', 'classe_actuelle.section', 'classe_actuelle.option'])
                                            ->get();
                                    }
                                }
                            }
                        @endphp
                        @forelse($enfants as $enfant)
                            @php
                                $classeComplet = $enfant->classe_actuelle->nom ?? 'N/A';
                                if ($enfant->classe_actuelle && $enfant->classe_actuelle->section) {
                                    $classeComplet .= ' ' . $enfant->classe_actuelle->section->nom_section;
                                }
                                if ($enfant->classe_actuelle && $enfant->classe_actuelle->section_lettre) {
                                    $classeComplet .= ' ' . $enfant->classe_actuelle->section_lettre;
                                }
                                if ($enfant->classe_actuelle && $enfant->classe_actuelle->option) {
                                    $classeComplet .= ' (' . $enfant->classe_actuelle->option->nom_option . ')';
                                }
                            @endphp
                            <li class="nxl-item">
                                <a class="nxl-link" href="{{ route('dashboard.parent.notes', $enfant->id) }}">
                                    <i class="feather-user me-2"></i>
                                    {{ $enfant->personne->nom_complet ?? 'Élève' }}
                                    <small class="text-muted d-block ms-3 mt-1">
                                        <i class="feather-book me-1 fs-10"></i>
                                        {{ $classeComplet }}
                                    </small>
                                </a>
                            </li>
                        @empty
                            <li class="nxl-item">
                                <span class="nxl-link text-muted">
                                    <i class="feather-info me-2"></i>Aucun enfant enregistré
                                </span>
                            </li>
                        @endforelse
                    </ul>
                </li>

                <li class="nxl-item nxl-hasmenu {{ request()->routeIs('dashboard.parent.bulletins*') ? 'active' : '' }}">
                    <a href="javascript:void(0);" class="nxl-link">
                        <span class="nxl-micon"><i class="feather-file-text"></i></span>
                        <span class="nxl-mtext">Bulletins</span>
                        <span class="nxl-arrow"><i class="feather-chevron-right"></i></span>
                    </a>
                    <ul class="nxl-submenu">
                        @php
                            $authUser = Auth::user();
                            $parent = null;
                            $enfants = collect();

                            if ($authUser && method_exists($authUser, 'getAuthIdentifier')) {
                                $userId = $authUser->getAuthIdentifier();
                                $utilisateur = \App\Models\Utilisateur::with(['personne'])->find($userId);

                                if ($utilisateur && $utilisateur->personne) {
                                    $parent = \App\Models\Parents::where('personne_id', $utilisateur->personne->id)->first();

                                    if ($parent) {
                                        $enfants = $parent
                                            ->eleves()
                                            ->with(['personne', 'classe_actuelle.section', 'classe_actuelle.option'])
                                            ->get();
                                    }
                                }
                            }
                        @endphp
                        @forelse($enfants as $enfant)
                            @php
                                $classeComplet = $enfant->classe_actuelle->nom ?? 'N/A';
                                if ($enfant->classe_actuelle && $enfant->classe_actuelle->section) {
                                    $classeComplet .= ' ' . $enfant->classe_actuelle->section->nom_section;
                                }
                                if ($enfant->classe_actuelle && $enfant->classe_actuelle->section_lettre) {
                                    $classeComplet .= ' ' . $enfant->classe_actuelle->section_lettre;
                                }
                                if ($enfant->classe_actuelle && $enfant->classe_actuelle->option) {
                                    $classeComplet .= ' (' . $enfant->classe_actuelle->option->nom_option . ')';
                                }
                            @endphp
                            <li class="nxl-item">
                                <a class="nxl-link" href="{{ route('dashboard.parent.bulletins', $enfant->id) }}">
                                    <i class="feather-user me-2"></i>
                                    {{ $enfant->personne->nom_complet ?? 'Élève' }}
                                    <small class="text-muted d-block ms-3 mt-1">
                                        <i class="feather-book me-1 fs-10"></i>
                                        {{ $classeComplet }}
                                    </small>
                                </a>
                            </li>
                        @empty
                            <li class="nxl-item">
                                <span class="nxl-link text-muted">
                                    <i class="feather-info me-2"></i>Aucun enfant enregistré
                                </span>
                            </li>
                        @endforelse
                    </ul>
                </li>

                <li class="nxl-item nxl-hasmenu {{ request()->routeIs('dashboard.parent.absences*') ? 'active' : '' }}">
                    <a href="javascript:void(0);" class="nxl-link">
                        <span class="nxl-micon"><i class="feather-calendar"></i></span>
                        <span class="nxl-mtext">Absences</span>
                        <span class="nxl-arrow"><i class="feather-chevron-right"></i></span>
                    </a>
                    <ul class="nxl-submenu">
                        @php
                            $authUser = Auth::user();
                            $parent = null;
                            $enfants = collect();

                            if ($authUser && method_exists($authUser, 'getAuthIdentifier')) {
                                $userId = $authUser->getAuthIdentifier();
                                $utilisateur = \App\Models\Utilisateur::with(['personne'])->find($userId);

                                if ($utilisateur && $utilisateur->personne) {
                                    $parent = \App\Models\Parents::where('personne_id', $utilisateur->personne->id)->first();

                                    if ($parent) {
                                        $enfants = $parent
                                            ->eleves()
                                            ->with(['personne', 'classe_actuelle.section', 'classe_actuelle.option'])
                                            ->get();
                                    }
                                }
                            }
                        @endphp
                        @forelse($enfants as $enfant)
                            @php
                                $classeComplet = $enfant->classe_actuelle->nom ?? 'N/A';
                                if ($enfant->classe_actuelle && $enfant->classe_actuelle->section) {
                                    $classeComplet .= ' ' . $enfant->classe_actuelle->section->nom_section;
                                }
                                if ($enfant->classe_actuelle && $enfant->classe_actuelle->section_lettre) {
                                    $classeComplet .= ' ' . $enfant->classe_actuelle->section_lettre;
                                }
                                if ($enfant->classe_actuelle && $enfant->classe_actuelle->option) {
                                    $classeComplet .= ' (' . $enfant->classe_actuelle->option->nom_option . ')';
                                }
                            @endphp
                            <li class="nxl-item">
                                <a class="nxl-link" href="{{ route('dashboard.parent.absences', $enfant->id) }}">
                                    <i class="feather-user me-2"></i>
                                    {{ $enfant->personne->nom_complet ?? 'Élève' }}
                                    <small class="text-muted d-block ms-3 mt-1">
                                        <i class="feather-book me-1 fs-10"></i>
                                        {{ $classeComplet }}
                                    </small>
                                </a>
                            </li>
                        @empty
                            <li class="nxl-item">
                                <span class="nxl-link text-muted">
                                    <i class="feather-info me-2"></i>Aucun enfant enregistré
                                </span>
                            </li>
                        @endforelse
                    </ul>
                </li>

                <li class="nxl-item nxl-hasmenu {{ request()->routeIs('dashboard.parent.emploi-du-temps*') ? 'active' : '' }}">
                    <a href="javascript:void(0);" class="nxl-link">
                        <span class="nxl-micon"><i class="feather-clock"></i></span>
                        <span class="nxl-mtext">Emploi du temps</span>
                        <span class="nxl-arrow"><i class="feather-chevron-right"></i></span>
                    </a>
                    <ul class="nxl-submenu">
                        @php
                            $authUser = Auth::user();
                            $parent = null;
                            $enfants = collect();

                            if ($authUser && method_exists($authUser, 'getAuthIdentifier')) {
                                $userId = $authUser->getAuthIdentifier();
                                $utilisateur = \App\Models\Utilisateur::with(['personne'])->find($userId);

                                if ($utilisateur && $utilisateur->personne) {
                                    $parent = \App\Models\Parents::where('personne_id', $utilisateur->personne->id)->first();

                                    if ($parent) {
                                        $enfants = $parent
                                            ->eleves()
                                            ->with(['personne', 'classe_actuelle.section', 'classe_actuelle.option'])
                                            ->get();
                                    }
                                }
                            }
                        @endphp
                        @forelse($enfants as $enfant)
                            @php
                                $classeComplet = $enfant->classe_actuelle->nom ?? 'N/A';
                                if ($enfant->classe_actuelle && $enfant->classe_actuelle->section) {
                                    $classeComplet .= ' ' . $enfant->classe_actuelle->section->nom_section;
                                }
                                if ($enfant->classe_actuelle && $enfant->classe_actuelle->section_lettre) {
                                    $classeComplet .= ' ' . $enfant->classe_actuelle->section_lettre;
                                }
                                if ($enfant->classe_actuelle && $enfant->classe_actuelle->option) {
                                    $classeComplet .= ' (' . $enfant->classe_actuelle->option->nom_option . ')';
                                }
                            @endphp
                            <li class="nxl-item">
                                <a class="nxl-link" href="{{ route('dashboard.parent.emploi-du-temps', $enfant->id) }}">
                                    <i class="feather-user me-2"></i>
                                    {{ $enfant->personne->nom_complet ?? 'Élève' }}
                                    <small class="text-muted d-block ms-3 mt-1">
                                        <i class="feather-book me-1 fs-10"></i>
                                        {{ $classeComplet }}
                                    </small>
                                </a>
                            </li>
                        @empty
                            <li class="nxl-item">
                                <span class="nxl-link text-muted">
                                    <i class="feather-info me-2"></i>Aucun enfant enregistré
                                </span>
                            </li>
                        @endforelse
                    </ul>
                </li>

                <!-- ========== FINANCES ========== -->
                <li class="nxl-item nxl-caption">
                    <label>Finances</label>
                </li>
                <li class="nxl-item nxl-hasmenu {{ request()->routeIs('dashboard.parent.paiements*') ? 'active' : '' }}">
                    <a href="javascript:void(0);" class="nxl-link">
                        <span class="nxl-micon"><i class="feather-dollar-sign"></i></span>
                        <span class="nxl-mtext">Paiements</span>
                        <span class="nxl-arrow"><i class="feather-chevron-right"></i></span>
                    </a>
                    <ul class="nxl-submenu">
                        @php
                            $authUser = Auth::user();
                            $parent = null;
                            $enfants = collect();

                            if ($authUser && method_exists($authUser, 'getAuthIdentifier')) {
                                $userId = $authUser->getAuthIdentifier();
                                $utilisateur = \App\Models\Utilisateur::with(['personne'])->find($userId);

                                if ($utilisateur && $utilisateur->personne) {
                                    $parent = \App\Models\Parents::where('personne_id', $utilisateur->personne->id)->first();

                                    if ($parent) {
                                        $enfants = $parent
                                            ->eleves()
                                            ->with(['personne', 'classe_actuelle.section', 'classe_actuelle.option'])
                                            ->get();
                                    }
                                }
                            }
                        @endphp
                        @forelse($enfants as $enfant)
                            @php
                                $classeComplet = $enfant->classe_actuelle->nom ?? 'N/A';
                                if ($enfant->classe_actuelle && $enfant->classe_actuelle->section) {
                                    $classeComplet .= ' ' . $enfant->classe_actuelle->section->nom_section;
                                }
                                if ($enfant->classe_actuelle && $enfant->classe_actuelle->section_lettre) {
                                    $classeComplet .= ' ' . $enfant->classe_actuelle->section_lettre;
                                }
                                if ($enfant->classe_actuelle && $enfant->classe_actuelle->option) {
                                    $classeComplet .= ' (' . $enfant->classe_actuelle->option->nom_option . ')';
                                }
                            @endphp
                            <li class="nxl-item">
                                <a class="nxl-link" href="{{ route('dashboard.parent.paiements', $enfant->id) }}">
                                    <i class="feather-user me-2"></i>
                                    {{ $enfant->personne->nom_complet ?? 'Élève' }}
                                    <small class="text-muted d-block ms-3 mt-1">
                                        <i class="feather-book me-1 fs-10"></i>
                                        {{ $classeComplet }}
                                    </small>
                                </a>
                            </li>
                        @empty
                            <li class="nxl-item">
                                <span class="nxl-link text-muted">
                                    <i class="feather-info me-2"></i>Aucun enfant enregistré
                                </span>
                            </li>
                        @endforelse
                    </ul>
                </li>

                <!-- ========== COMMUNICATION ========== -->
                <li class="nxl-item nxl-caption">
                    <label>Communication</label>
                </li>
                <li class="nxl-item nxl-hasmenu {{ request()->routeIs('dashboard.parent.messages*') ? 'active' : '' }}">
                    <a href="javascript:void(0);" class="nxl-link">
                        <span class="nxl-micon"><i class="feather-message-square"></i></span>
                        <span class="nxl-mtext">Messages</span>
                        <span class="nxl-arrow"><i class="feather-chevron-right"></i></span>
                    </a>
                    <ul class="nxl-submenu">
                        <li class="nxl-item">
                            <a class="nxl-link" href="{{ route('dashboard.parent.messages.index') }}">
                                <i class="feather-message-circle me-2"></i>Boîte de réception
                            </a>
                        </li>
                        <li class="nxl-item">
                            <a class="nxl-link" href="{{ route('accueil.notifications') }}">
                                <i class="feather-bell me-2"></i>Notifications
                            </a>
                        </li>
                    </ul>
                </li>

                <!-- ========== AIDE ========== -->
                <li class="nxl-item nxl-caption">
                    <label>Aide</label>
                </li>
                <li class="nxl-item">
                    <a href="{{ route('dashboard.parent.agent.index') }}" class="nxl-link">
                        <span class="nxl-micon"><i class="feather-life-buoy"></i></span>
                        <span class="nxl-mtext">Centre d'aide</span>
                    </a>
                </li>

                <!-- ========== INFORMATIONS ========== -->
                <li class="nxl-item nxl-caption">
                    <label>Informations</label>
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
<!--! [Start] Header PARENT !-->
<!--! ================================================================ !-->
<header class="nxl-header">
    <div class="header-wrapper">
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

        <div class="header-right ms-auto">
            <div class="d-flex align-items-center">
                <!-- User Dropdown -->
                <div class="dropdown nxl-h-item">
                    <a href="javascript:void(0);" class="nxl-head-link me-0" data-bs-toggle="dropdown" role="button" data-bs-auto-close="outside">
                        @php
                            $authUser = Auth::user();
                            $utilisateur = null;
                            $initials = '';
                            $photoUrl = '';

                            if ($authUser && method_exists($authUser, 'getAuthIdentifier')) {
                                $userId = $authUser->getAuthIdentifier();
                                if ($userId) {
                                    $utilisateur = \App\Models\Utilisateur::with(['personne', 'role'])->find($userId);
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
                                                $roleName = 'Parent';
                                            }
                                        } else {
                                            $displayName = 'Utilisateur';
                                            $roleName = 'Parent';
                                        }
                                    @endphp
                                    <h6 class="text-dark mb-0">{{ $displayName }}</h6>
                                    <span class="fs-12 fw-medium text-muted">{{ $roleName }}</span>
                                </div>
                            </div>
                        </div>

                        <div class="dropdown-divider"></div>

                        <a href="{{ route('dashboard.parent.profil') }}" class="dropdown-item">
                            <i class="feather-user me-2"></i> Mon profil
                        </a>
                        <a href="{{ route('dashboard.parent.enfants') }}" class="dropdown-item">
                            <i class="feather-users me-2"></i> Mes enfants
                        </a>
                        <a href="{{ route('dashboard.parent.messages.index') }}" class="dropdown-item">
                            <i class="feather-message-square me-2"></i> Messages
                        </a>
                        <a href="{{ route('dashboard.parent.agent.index') }}" class="dropdown-item">
                            <i class="feather-life-buoy me-2"></i> Centre d'aide
                        </a>

                        <div class="dropdown-divider"></div>

                        <a href="#" class="dropdown-item">
                            <i class="feather-settings me-2"></i> Paramètres
                        </a>

                        <div class="dropdown-divider"></div>

                        <a href="{{ route('logout') }}" class="dropdown-item text-danger"
                            onclick="event.preventDefault(); document.getElementById('logout-form-header').submit();">
                            <i class="feather-log-out me-2"></i> Déconnexion
                        </a>
                        <form id="logout-form-header" action="{{ route('logout') }}" method="POST" style="display: none;">
                            @csrf
                        </form>
                    </div>
                </div>

                <!-- Notifications Dropdown -->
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
                                    <a href="{{ route('dashboard.parent.enfants') }}" class="flex-fill border rounded py-1 px-2 text-center fs-11 fw-semibold">Mes enfants</a>
                                    <a href="#" class="flex-fill border rounded py-1 px-2 text-center fs-11 fw-semibold">Notes</a>
                                    <a href="#" class="flex-fill border rounded py-1 px-2 text-center fs-11 fw-semibold">Bulletins</a>
                                    <a href="#" class="flex-fill border rounded py-1 px-2 text-center fs-11 fw-semibold">Paiements</a>
                                    <a href="#" class="flex-fill border rounded py-1 px-2 text-center fs-11 fw-semibold">Absences</a>
                                    <a href="{{ route('dashboard.parent.profil') }}" class="flex-fill border rounded py-1 px-2 text-center fs-11 fw-semibold">Mon profil</a>
                                    <a href="{{ route('dashboard.parent.agent.index') }}" class="flex-fill border rounded py-1 px-2 text-center fs-11 fw-semibold">Centre d'aide</a>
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
                        @if (isset($evenementsAujourdhui) && $evenementsAujourdhui > 0)
                            <span class="badge bg-success nxl-h-badge">{{ $evenementsAujourdhui }}</span>
                        @endif
                    </a>
                    <div class="dropdown-menu dropdown-menu-end nxl-h-dropdown nxl-timesheets-menu">
                        <div class="d-flex justify-content-between align-items-center timesheets-head">
                            <h6 class="fw-bold text-dark mb-0">Calendrier</h6>
                            <a href="javascript:void(0);" class="fs-11 text-success text-end ms-auto" data-bs-toggle="tooltip" title="Événements à venir">
                                <i class="feather-calendar"></i> <span>{{ $evenementsAVenirCount ?? 0 }} à venir</span>
                            </a>
                        </div>
                        <div class="d-flex justify-content-between align-items-center flex-column timesheets-body">
                            @if (isset($evenementsDuJour) && count($evenementsDuJour) > 0)
                                @foreach ($evenementsDuJour as $evenement)
                                    <div class="d-flex align-items-center w-100 mb-3 p-2 border-bottom">
                                        <div class="avatar-text bg-soft-{{ $evenement['couleur'] ?? 'primary' }} text-{{ $evenement['couleur'] ?? 'primary' }} me-3">
                                            <i class="{{ $evenement['icone'] ?? 'feather-calendar' }}"></i>
                                        </div>
                                        <div class="flex-grow-1">
                                            <h6 class="mb-1">{{ $evenement['titre'] }}</h6>
                                            <p class="fs-11 text-muted mb-0">{{ $evenement['heure'] ?? 'Toute la journée' }}</p>
                                        </div>
                                    </div>
                                @endforeach
                            @else
                                <i class="feather-calendar fs-1 mb-4"></i>
                                <p class="text-muted">Aucun événement aujourd'hui!</p>
                            @endif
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
    // NOTIFICATIONS - DROPDOWN SIMPLE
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
            console.log('📡 Chargement...');

            fetch('/accueil/api/notifications/dropdown', {
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content
                    }
                })
                .then(res => res.json())
                .then(data => {
                    console.log('📊 Notifications:', data);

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
            console.log('📌 Marquage:', id);
            fetch(`/notifications/${id}/read`, {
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
            console.log('📌 Marquage tout');
            fetch('/notifications/read-all', {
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
    .avatar-image img {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        object-fit: cover;
    }

    .table-hover tbody tr:hover {
        background-color: rgba(52, 84, 209, 0.05);
    }

    .table-active {
        background-color: rgba(52, 84, 209, 0.08) !important;
    }

    .badge {
        font-size: 0.75rem;
        font-weight: 500;
        padding: 0.35rem 0.65rem;
    }

    .fs-10 {
        font-size: 10px;
    }

    .fs-12 {
        font-size: 12px;
    }

    .fs-13 {
        font-size: 13px;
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

    .avatar-text.avatar-sm {
        width: 36px;
        height: 36px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .avatar-text.avatar-md {
        width: 40px;
        height: 40px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 600;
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

    .card.expanded .table-responsive {
        height: calc(100vh - 200px) !important;
        overflow-y: auto !important;
    }

    .pagination {
        margin-bottom: 0;
        gap: 5px;
    }

    .page-item .page-link {
        color: #3454d1;
        border-radius: 6px !important;
        margin: 0 2px;
        border: 1px solid #dee2e6;
        padding: 0.5rem 0.85rem;
    }

    .page-item.active .page-link {
        background-color: #3454d1;
        border-color: #3454d1;
        color: white;
    }

    .page-item.disabled .page-link {
        color: #6c757d;
        pointer-events: none;
        background-color: #fff;
        border-color: #dee2e6;
    }

    .progress {
        background-color: rgba(52, 84, 209, 0.1);
        border-radius: 10px;
    }

    .progress-bar {
        border-radius: 10px;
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
        color: #1e2125;
        background-color: #f8f9fa;
    }

    .dropdown-menu button.dropdown-item.text-success:hover {
        color: #fff !important;
        background-color: #198754 !important;
    }

    .dropdown-menu button.dropdown-item.text-danger:hover {
        color: #fff !important;
        background-color: #dc3545 !important;
    }

    .dropdown-menu button.dropdown-item i {
        margin-right: 0.5rem;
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

    /* Notifications Styles */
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

    .bg-primary {
        background-color: #3454d1 !important;
    }

    .bg-success {
        background-color: #28a745 !important;
    }

    .bg-info {
        background-color: #17a2b8 !important;
    }

    .bg-danger {
        background-color: #dc3545 !important;
    }

    .bg-warning {
        background-color: #ffc107 !important;
    }

    .badge.bg-danger {
        background-color: #dc3545 !important;
        color: white;
        padding: 3px 6px;
        border-radius: 10px;
        font-size: 11px;
        margin-left: 5px;
    }

    .bg-soft-primary {
        background-color: rgba(52, 84, 209, 0.1);
    }

    .bg-soft-success {
        background-color: rgba(40, 167, 69, 0.1);
    }

    .bg-soft-info {
        background-color: rgba(23, 162, 184, 0.1);
    }

    .bg-soft-warning {
        background-color: rgba(255, 193, 7, 0.1);
    }

    .bg-soft-danger {
        background-color: rgba(220, 53, 69, 0.1);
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

    .nxl-timesheets-menu {
        min-width: 280px !important;
        padding: 0 !important;
        border: 1px solid rgba(0, 0, 0, 0.15) !important;
        border-radius: 8px !important;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2) !important;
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

    .nxl-timesheets-menu .dropdown-item i {
        margin-right: 10px !important;
        font-size: 16px !important;
    }

    @media (max-width: 768px) {
        #notif-dropdown {
            min-width: 280px;
        }
    }
</style>
<!--! ================================================================ !-->
<!--! [End] Header !-->
<!--! ================================================================ !-->