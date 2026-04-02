<!--! ================================================================ !-->
<!--! [Start] Navigation Menu !-->
<!--! ================================================================ !-->
<nav class="nxl-navigation">
    <div class="navbar-wrapper">
        <div class="m-header">
            <a href="#" class="b-brand">
                <!-- ========   change your logo hear   ============ -->
                <img src="{{ asset('assets/images/logo-full.png') }} " alt="Logo SchoolApp RDC" class="logo logo-lg" />
                <img src="{{ asset('assets/images/logo-abbr.png') }}" alt="Logo SchoolApp RDC" class="logo logo-sm" />
            </a>
        </div>
        <div class="navbar-content">
            <ul class="nxl-navbar">
                <li class="nxl-item nxl-caption">
                    <label>Navigation</label>
                </li>
                <li class="nxl-item nxl-hasmenu">
                    <a href="javascript:void(0);" class="nxl-link">
                        <span class="nxl-micon"><i class="feather-airplay"></i></span>
                        <span class="nxl-mtext">Tableau de bord enseignant</span><span class="nxl-arrow"><i
                                class="feather-chevron-right"></i></span>
                    </a>
                    <ul class="nxl-submenu">
                        <li class="nxl-item"><a class="nxl-link" href="{{ route('accueil.index') }}">Accueil</a></li>
                        <li class="nxl-item"><a class="nxl-link" href="{{ route('accueil.statistiques') }}">Statistiques</a></li>
                    </ul>
                </li>
                <li class="nxl-item nxl-hasmenu">
                    <a href="javascript:void(0);" class="nxl-link">
                        <span class="nxl-micon"><i class="feather-users"></i></span>
                        <span class="nxl-mtext">Gestion des élèves</span><span class="nxl-arrow"><i
                                class="feather-chevron-right"></i></span>
                    </a>
                    <ul class="nxl-submenu">
                        <li class="nxl-item"><a class="nxl-link" href="{{ route('admin.eleves.index') }}">Liste des élèves</a></li>
                        <li class="nxl-item"><a class="nxl-link" href="{{ route('admin.inscription.multiple') }}">Inscriptions</a></li>
                        <li class="nxl-item"><a class="nxl-link" href="{{ route('admin.absences-eleves.index') }}">Absences</a></li>
                        <li class="nxl-item"><a class="nxl-link" href="#">Sanctions</a></li>
                    </ul>
                </li>
                <li class="nxl-item nxl-hasmenu">
                    <a href="javascript:void(0);" class="nxl-link">
                        <span class="nxl-micon"><i class="feather-book"></i></span>
                        <span class="nxl-mtext">Gestion pédagogique</span><span class="nxl-arrow"><i
                                class="feather-chevron-right"></i></span>
                    </a>
                    <ul class="nxl-submenu">
                        <li class="nxl-item"><a class="nxl-link" href="{{ route('admin.classes.index') }}">Classes</a></li>
                        <li class="nxl-item"><a class="nxl-link" href="{{ route('admin.matieres.index') }}">Matières</a></li>
                        <li class="nxl-item"><a class="nxl-link" href="{{ route('admin.cours.index') }}">Cours et emplois du temps</a></li>
                        <li class="nxl-item"><a class="nxl-link" href="{{ route('admin.evaluations.index') }}">Notes et évaluations</a></li>
                        <li class="nxl-item"><a class="nxl-link" href="{{ route('admin.bulletins.index') }}">Bulletins scolaires</a></li>
                        <li class="nxl-item"><a class="nxl-link" href="{{ route('admin.pourcentages.index') }}">Classements</a></li>
                    </ul>
                </li>
                <li class="nxl-item nxl-hasmenu">
                    <a href="javascript:void(0);" class="nxl-link">
                        <span class="nxl-micon"><i class="feather-dollar-sign"></i></span>
                        <span class="nxl-mtext">Gestion financière</span><span class="nxl-arrow"><i
                                class="feather-chevron-right"></i></span>
                    </a>
                    <ul class="nxl-submenu">
                        <li class="nxl-item"><a class="nxl-link" href="{{ route('admin.frais-scolaires.index') }}">Frais scolaires</a></li>
                        <li class="nxl-item"><a class="nxl-link" href="{{ route('admin.paiements.index') }}">Paiements</a></li>
                        <li class="nxl-item"><a class="nxl-link" href="{{ route('admin.rapports-finance.index') }}">Rapports financiers</a></li>
                    </ul>
                </li>
                <!-- Dans la section Personnel, après la route des enseignants -->
                <li class="nxl-item nxl-hasmenu">
                    <a href="javascript:void(0);" class="nxl-link">
                        <span class="nxl-micon"><i class="feather-user"></i></span>
                        <span class="nxl-mtext">Personnel</span><span class="nxl-arrow"><i
                                class="feather-chevron-right"></i></span>
                    </a>
                    <ul class="nxl-submenu">
                        <li class="nxl-item"><a class="nxl-link" href="{{ route('admin.enseignants.index') }}">Enseignants</a></li>
                        <li class="nxl-item"><a class="nxl-link" href="{{ route('admin.absences-enseignants.index') }}">Absences des enseignants</a></li>
                        <li class="nxl-item"><a class="nxl-link" href="#">Administratifs</a></li>
                        <li class="nxl-item"><a class="nxl-link" href="#">Direction</a></li>
                        <li class="nxl-item"><a class="nxl-link" href="{{ route('admin.parents.index') }}">Parents</a></li>
                    </ul>
                </li>
                <li class="nxl-item nxl-hasmenu">
                    <a href="javascript:void(0);" class="nxl-link">
                        <span class="nxl-micon"><i class="feather-calendar"></i></span>
                        <span class="nxl-mtext">Calendrier scolaire</span><span class="nxl-arrow"><i
                                class="feather-chevron-right"></i></span>
                    </a>
                    <ul class="nxl-submenu">
                        <li class="nxl-item"><a class="nxl-link" href="{{ route('admin.annees-scolaires.index') }}">Années scolaires</a></li>
                        <li class="nxl-item"><a class="nxl-link" href="{{ route('admin.trimestres.index') }}">Trimestres</a></li>
                        <li class="nxl-item"><a class="nxl-link" href="{{ route('admin.semestres.index') }}">Semestres</a></li>
                        <li class="nxl-item"><a class="nxl-link" href="{{ route('admin.periodes.index') }}">Périodes</a></li>
                        <li class="nxl-item"><a class="nxl-link" href="{{ route('admin.types-evaluation.index') }}">Type Evaluation</a></li>
                        <li class="nxl-item"><a class="nxl-link" href="{{ route('admin.evenements.index') }}">Événements</a></li>
                    </ul>
                </li>
                <li class="nxl-item nxl-hasmenu">
                    <a href="javascript:void(0);" class="nxl-link">
                        <span class="nxl-micon"><i class="feather-file-text"></i></span>
                        <span class="nxl-mtext">Rapports</span><span class="nxl-arrow"><i
                                class="feather-chevron-right"></i></span>
                    </a>
                    <ul class="nxl-submenu">
                        <li class="nxl-item"><a class="nxl-link" href="{{ route('accueil.statistiques') }}">Statistiques élèves</a></li>
                        <li class="nxl-item"><a class="nxl-link" href="{{ route('admin.rapports-finance.index') }}">Rapports financiers</a></li>
                        <li class="nxl-item"><a class="nxl-link" href="#">Rapports académiques</a></li>
                        <li class="nxl-item"><a class="nxl-link" href="{{ route('admin.bulletins.index') }}">Bulletins périodiques</a></li>
                    </ul>
                </li>
                <li class="nxl-item nxl-hasmenu">
                    <a href="javascript:void(0);" class="nxl-link">
                        <span class="nxl-micon"><i class="feather-briefcase"></i></span>
                        <span class="nxl-mtext">Inventaire</span><span class="nxl-arrow"><i
                                class="feather-chevron-right"></i></span>
                    </a>
                    <ul class="nxl-submenu">
                        <li class="nxl-item"><a class="nxl-link" href="#">Matériel scolaire</a></li>
                        <li class="nxl-item"><a class="nxl-link" href="#">Livres</a></li>
                        <li class="nxl-item"><a class="nxl-link" href="#">Prêts de matériel</a></li>
                        <li class="nxl-item"><a class="nxl-link" href="#">Équipements</a></li>
                    </ul>
                </li>
                <li class="nxl-item nxl-hasmenu">
                    <a href="javascript:void(0);" class="nxl-link">
                        <span class="nxl-micon"><i class="feather-message-square"></i></span>
                        <span class="nxl-mtext">Communication</span><span class="nxl-arrow"><i
                                class="feather-chevron-right"></i></span>
                    </a>
                    <ul class="nxl-submenu">
                        <li class="nxl-item"><a class="nxl-link" href="#">Messages</a></li>
                        <li class="nxl-item"><a class="nxl-link" href="#">Annonces</a></li>
                        <li class="nxl-item"><a class="nxl-link" href="{{ route('accueil.notifications') }}">Notifications</a></li>
                        <li class="nxl-item"><a class="nxl-link" href="{{ route('admin.parents.index') }}">Parents</a></li>
                    </ul>
                </li>
                <li class="nxl-item nxl-hasmenu">
                    <a href="javascript:void(0);" class="nxl-link">
                        <span class="nxl-micon"><i class="feather-settings"></i></span>
                        <span class="nxl-mtext">Configuration</span><span class="nxl-arrow"><i
                                class="feather-chevron-right"></i></span>
                    </a>
                    <ul class="nxl-submenu">
                        <li class="nxl-item"><a class="nxl-link" href="{{ route('admin.etablissements.index') }}">Établissement</a></li>
                        <li class="nxl-item"><a class="nxl-link" href="#">Paramètres bulletins</a></li>
                        <li class="nxl-item"><a class="nxl-link" href="{{ route('admin.sections.index') }}">Section</a></li>
                        <li class="nxl-item"><a class="nxl-link" href="{{ route('admin.options.index') }}">Option</a></li>
                        <li class="nxl-item"><a class="nxl-link" href="{{ route('admin.devises.index') }}">Devises</a></li>
                        <li class="nxl-item"><a class="nxl-link" href="{{ route('admin.niveaux.index') }}">Niveaux scolaires</a></li>
                    </ul>
                </li>
                <li class="nxl-item nxl-hasmenu">
                    <a href="javascript:void(0);" class="nxl-link">
                        <span class="nxl-micon"><i class="feather-shield"></i></span>
                        <span class="nxl-mtext">Administration</span><span class="nxl-arrow"><i
                                class="feather-chevron-right"></i></span>
                    </a>
                    <ul class="nxl-submenu">
                        <li class="nxl-item"><a class="nxl-link" href="{{ route('admin.utilisateurs.index') }}">Utilisateurs</a></li>
                        <li class="nxl-item"><a class="nxl-link" href="{{ route('admin.roles.index') }}">Rôles et permissions</a></li>
                        <li class="nxl-item"><a class="nxl-link" href="#">Logs d'audit</a></li>
                        <li class="nxl-item"><a class="nxl-link" href="#">Sauvegarde</a></li>
                    </ul>
                </li>
                <li class="nxl-item nxl-hasmenu">
                    <a href="javascript:void(0);" class="nxl-link">
                        <span class="nxl-micon"><i class="feather-life-buoy"></i></span>
                        <span class="nxl-mtext">Centre d'aide</span>
                    </a>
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
        <!--! [Start] Header Left !-->
        <div class="header-left d-flex align-items-center gap-4">
            <!--! [Start] nxl-head-mobile-toggler !-->
            <a href="javascript:void(0);" class="nxl-head-mobile-toggler" id="mobile-collapse">
                <div class="hamburger hamburger--arrowturn">
                    <div class="hamburger-box">
                        <div class="hamburger-inner"></div>
                    </div>
                </div>
            </a>
            <!--! [Start] nxl-head-mobile-toggler !-->
            <!--! [Start] nxl-navigation-toggle !-->
            <div class="nxl-navigation-toggle">
                <a href="javascript:void(0);" id="menu-mini-button">
                    <i class="feather-align-left"></i>
                </a>
                <a href="javascript:void(0);" id="menu-expend-button" style="display: none">
                    <i class="feather-arrow-right"></i>
                </a>
            </div>
            <!--! [End] nxl-navigation-toggle !-->
            <!--! [Start] nxl-lavel-mega-menu-toggle !-->
            <div class="nxl-lavel-mega-menu-toggle d-flex d-lg-none">
                <a href="javascript:void(0);" id="nxl-lavel-mega-menu-open">
                    <i class="feather-align-left"></i>
                </a>
            </div>
            <!--! [End] nxl-lavel-mega-menu-toggle !-->
            <!--! [Start] nxl-lavel-mega-menu !-->
            <div class="nxl-drp-link nxl-lavel-mega-menu">
                <div class="nxl-lavel-mega-menu-toggle d-flex d-lg-none">
                    <a href="javascript:void(0)" id="nxl-lavel-mega-menu-hide">
                        <i class="feather-arrow-left me-2"></i>
                        <span>Retour</span>
                    </a>
                </div>
                <!--! [Start] nxl-lavel-mega-menu-wrapper !-->
                <div class="nxl-lavel-mega-menu-wrapper d-flex gap-3">
                    <!--! [Start] nxl-lavel-menu !-->
                    <div class="dropdown nxl-h-item nxl-lavel-menu">
                        <a href="javascript:void(0);" class="avatar-text avatar-md bg-primary text-white"
                            data-bs-toggle="dropdown" data-bs-auto-close="outside">
                            <i class="feather-plus"></i>
                        </a>
                        <div class="dropdown-menu nxl-h-dropdown">
                            <div class="dropdown nxl-level-menu">
                                <a href="javascript:void(0);" class="dropdown-item">
                                    <span class="hstack">
                                        <i class="feather-book"></i>
                                        <span>Gestion pédagogique</span>
                                    </span>
                                    <i class="feather-chevron-right ms-auto me-0"></i>
                                </a>
                                <div class="dropdown-menu nxl-h-dropdown">
                                    <a href="{{ route('admin.classes.index') }}" class="dropdown-item">
                                        <i class="wd-5 ht-5 bg-gray-500 rounded-circle me-3"></i>
                                        <span>Classes</span>
                                    </a>
                                    <a href="{{ route('admin.matieres.index') }}" class="dropdown-item">
                                        <i class="wd-5 ht-5 bg-gray-500 rounded-circle me-3"></i>
                                        <span>Matières</span>
                                    </a>
                                    <a href="{{ route('admin.cours.index') }}" class="dropdown-item">
                                        <i class="wd-5 ht-5 bg-gray-500 rounded-circle me-3"></i>
                                        <span>Cours</span>
                                    </a>
                                    <a href="{{ route('admin.evaluations.index') }}" class="dropdown-item">
                                        <i class="wd-5 ht-5 bg-gray-500 rounded-circle me-3"></i>
                                        <span>Notes</span>
                                    </a>
                                    <a href="{{ route('admin.bulletins.index') }}" class="dropdown-item">
                                        <i class="wd-5 ht-5 bg-gray-500 rounded-circle me-3"></i>
                                        <span>Bulletins</span>
                                    </a>
                                </div>
                            </div>
                            <div class="dropdown-divider"></div>
                            <div class="dropdown nxl-level-menu">
                                <a href="javascript:void(0);" class="dropdown-item">
                                    <span class="hstack">
                                        <i class="feather-file-text"></i>
                                        <span>Rapports</span>
                                    </span>
                                    <i class="feather-chevron-right ms-auto me-0"></i>
                                </a>
                                <div class="dropdown-menu nxl-h-dropdown">
                                    <a href="{{ route('accueil.statistiques') }}" class="dropdown-item">
                                        <i class="wd-5 ht-5 bg-gray-500 rounded-circle me-3"></i>
                                        <span>Statistiques élèves</span>
                                    </a>
                                    <a href="{{ route('admin.rapports-finance.index') }}" class="dropdown-item">
                                        <i class="wd-5 ht-5 bg-gray-500 rounded-circle me-3"></i>
                                        <span>Rapports financiers</span>
                                    </a>
                                    <a href="{{ route('admin.bulletins.index') }}" class="dropdown-item">
                                        <i class="wd-5 ht-5 bg-gray-500 rounded-circle me-3"></i>
                                        <span>Bulletins périodiques</span>
                                    </a>
                                </div>
                            </div>
                            <div class="dropdown nxl-level-menu">
                                <a href="javascript:void(0);" class="dropdown-item">
                                    <span class="hstack">
                                        <i class="feather-users"></i>
                                        <span>Élèves</span>
                                    </span>
                                    <i class="feather-chevron-right ms-auto me-0"></i>
                                </a>
                                <div class="dropdown-menu nxl-h-dropdown">
                                    <a href="{{ route('admin.eleves.index') }}" class="dropdown-item">
                                        <i class="wd-5 ht-5 bg-gray-500 rounded-circle me-3"></i>
                                        <span>Liste des élèves</span>
                                    </a>
                                    <a href="{{ route('admin.inscription.index') }}" class="dropdown-item">
                                        <i class="wd-5 ht-5 bg-gray-500 rounded-circle me-3"></i>
                                        <span>Inscriptions</span>
                                    </a>
                                    <a href="{{ route('admin.absences-eleves.index') }}" class="dropdown-item">
                                        <i class="wd-5 ht-5 bg-gray-500 rounded-circle me-3"></i>
                                        <span>Absences</span>
                                    </a>
                                </div>
                            </div>
                            <div class="dropdown nxl-level-menu">
                                <a href="javascript:void(0);" class="dropdown-item">
                                    <span class="hstack">
                                        <i class="feather-dollar-sign"></i>
                                        <span>Finances</span>
                                    </span>
                                    <i class="feather-chevron-right ms-auto me-0"></i>
                                </a>
                                <div class="dropdown-menu nxl-h-dropdown">
                                    <a href="{{ route('admin.frais-scolaires.index') }}" class="dropdown-item">
                                        <i class="wd-5 ht-5 bg-gray-500 rounded-circle me-3"></i>
                                        <span>Frais scolaires</span>
                                    </a>
                                    <a href="{{ route('admin.paiements.index') }}" class="dropdown-item">
                                        <i class="wd-5 ht-5 bg-gray-500 rounded-circle me-3"></i>
                                        <span>Paiements</span>
                                    </a>
                                    <a href="#" class="dropdown-item">
                                        <i class="wd-5 ht-5 bg-gray-500 rounded-circle me-3"></i>
                                        <span>Factures</span>
                                    </a>
                                </div>
                            </div>
                            <li class="nxl-item nxl-hasmenu">
                                <a href="javascript:void(0);" class="nxl-link">
                                    <span class="nxl-micon"><i class="feather-user"></i></span>
                                    <span class="nxl-mtext">Personnel</span><span class="nxl-arrow"><i
                                            class="feather-chevron-right"></i></span>
                                </a>
                                <ul class="nxl-submenu">
                                    <li class="nxl-item"><a class="nxl-link" href="{{ route('admin.enseignants.index') }}">Enseignants</a></li>
                                    <li class="nxl-item"><a class="nxl-link" href="#">Administratifs</a></li>
                                    <li class="nxl-item"><a class="nxl-link" href="#">Direction</a></li>
                                    <li class="nxl-item"><a class="nxl-link" href="{{ route('admin.parents.index') }}">Parents</a></li>
                                </ul>
                            </li>
                            <div class="dropdown-divider"></div>
                            <a href="javascript:void(0);" class="dropdown-item">
                                <i class="feather-plus"></i>
                                <span>Ajouter un nouvel élément</span>
                            </a>
                        </div>
                    </div>
                    <!--! [End] nxl-lavel-menu !-->
                    <!--! [Start] nxl-h-item nxl-mega-menu !-->
                    <div class="dropdown nxl-h-item nxl-mega-menu">
                        <a href="javascript:void(0);" class="btn btn-light-brand" data-bs-toggle="dropdown"
                            data-bs-auto-close="outside"> Menu rapide </a>
                        <div class="dropdown-menu nxl-h-dropdown" id="mega-menu-dropdown">
                            <div class="d-lg-flex align-items-start">
                                <!--! [Start] nxl-mega-menu-tabs !-->
                                <div class="nav flex-column nxl-mega-menu-tabs" role="tablist"
                                    aria-orientation="vertical">
                                    <button class="nav-link active nxl-mega-menu-sm" data-bs-toggle="pill"
                                        data-bs-target="#v-pills-general" type="button" role="tab">
                                        <span class="menu-icon">
                                            <i class="feather-airplay"></i>
                                        </span>
                                        <span class="menu-title">Général</span>
                                        <span class="menu-arrow">
                                            <i class="feather-chevron-right"></i>
                                        </span>
                                    </button>
                                    <button class="nav-link nxl-mega-menu-md" data-bs-toggle="pill"
                                        data-bs-target="#v-pills-academic" type="button" role="tab">
                                        <span class="menu-icon">
                                            <i class="feather-book"></i>
                                        </span>
                                        <span class="menu-title">Académique</span>
                                        <span class="menu-arrow">
                                            <i class="feather-chevron-right"></i>
                                        </span>
                                    </button>
                                    <button class="nav-link nxl-mega-menu-lg" data-bs-toggle="pill"
                                        data-bs-target="#v-pills-financial" type="button" role="tab">
                                        <span class="menu-icon">
                                            <i class="feather-dollar-sign"></i>
                                        </span>
                                        <span class="menu-title">Financier</span>
                                        <span class="menu-arrow">
                                            <i class="feather-chevron-right"></i>
                                        </span>
                                    </button>
                                    <button class="nav-link nxl-mega-menu-xl" data-bs-toggle="pill"
                                        data-bs-target="#v-pills-reports" type="button" role="tab">
                                        <span class="menu-icon">
                                            <i class="feather-file-text"></i>
                                        </span>
                                        <span class="menu-title">Rapports</span>
                                        <span class="menu-arrow">
                                            <i class="feather-chevron-right"></i>
                                        </span>
                                    </button>
                                </div>
                                <!--! [End] nxl-mega-menu-tabs !-->
                                <!--! [Start] nxl-mega-menu-tabs-content !-->
                                <div class="tab-content nxl-mega-menu-tabs-content">
                                    <!--! [Start] v-pills-general !-->
                                    <div class="tab-pane fade show active" id="v-pills-general" role="tabpanel">
                                        <div class="mb-4 rounded-3 border">
                                            <img src="{{ asset('assets/images/banner/mockup.png') }}"
                                                alt="SchoolApp RDC" class="img-fluid rounded-3" />
                                        </div>
                                        <h6 class="fw-bolder">SchoolApp RDC - Système de Gestion Scolaire</h6>
                                        <p class="fs-12 fw-normal text-muted text-truncate-3-line">Bienvenue sur le
                                            système de gestion scolaire pour la République Démocratique du Congo. Gérez
                                            votre établissement efficacement.</p>
                                        <a href="#" class="fs-13 fw-bold text-primary">Commencer &rarr;</a>
                                    </div>
                                    <!--! [End] v-pills-general !-->
                                    <!--! [Start] v-pills-academic !-->
                                    <div class="tab-pane fade" id="v-pills-academic" role="tabpanel">
                                        <div class="row g-4">
                                            <div class="col-lg-6">
                                                <h6 class="dropdown-item-title">Académique</h6>
                                                <a href="{{ route('admin.evaluations.index') }}" class="dropdown-item">
                                                    <i class="wd-5 ht-5 bg-gray-500 rounded-circle me-3"></i>
                                                    <span>Notes et évaluations</span>
                                                </a>
                                                <a href="{{ route('admin.bulletins.index') }}" class="dropdown-item">
                                                    <i class="wd-5 ht-5 bg-gray-500 rounded-circle me-3"></i>
                                                    <span>Bulletins scolaires</span>
                                                </a>
                                                <a href="{{ route('admin.pourcentages.index') }}" class="dropdown-item">
                                                    <i class="wd-5 ht-5 bg-gray-500 rounded-circle me-3"></i>
                                                    <span>Classements</span>
                                                </a>
                                                <a href="{{ route('admin.absences-eleves.index') }}" class="dropdown-item">
                                                    <i class="wd-5 ht-5 bg-gray-500 rounded-circle me-3"></i>
                                                    <span>Absences</span>
                                                </a>
                                                <a href="#" class="dropdown-item">
                                                    <i class="wd-5 ht-5 bg-gray-500 rounded-circle me-3"></i>
                                                    <span>Sanctions</span>
                                                </a>
                                            </div>
                                            <div class="col-lg-6">
                                                <div class="nxl-mega-menu-image">
                                                    <img src="{{ asset('assets/images/general/full-avatar.png') }}"
                                                        alt="" class="img-fluid full-user-avtar" />
                                                </div>
                                            </div>
                                        </div>
                                        <hr class="border-top-dashed" />
                                        <div class="d-lg-flex align-items-center justify-content-between">
                                            <div>
                                                <h6 class="menu-item-heading text-truncate-1-line">Besoin de plus de
                                                    fonctionnalités académiques?</h6>
                                                <p class="fs-12 text-muted mb-0 text-truncate-3-line">Nous sommes prêts
                                                    à développer des fonctionnalités personnalisées.</p>
                                            </div>
                                            <div class="mt-2 mt-lg-0">
                                                <a href="mailto:contact@schoolapprdc.cd"
                                                    class="fs-13 fw-bold text-primary">Nous contacter &rarr;</a>
                                            </div>
                                        </div>
                                    </div>
                                    <!--! [End] v-pills-academic !-->
                                    <!--! [Start] v-pills-financial !-->
                                    <div class="tab-pane fade" id="v-pills-financial" role="tabpanel">
                                        <div class="row g-lg-4 nxl-mega-menu-integrations">
                                            <div
                                                class="col-lg-12 d-lg-flex align-items-center justify-content-between mb-4 mb-lg-0">
                                                <div>
                                                    <h6 class="fw-bolder text-dark">Finances</h6>
                                                    <p class="fs-12 text-muted mb-0">Gérez tous les aspects financiers
                                                        de votre établissement.</p>
                                                </div>
                                                <div class="mt-2 mt-lg-0">
                                                    <a href="#" class="fs-13 text-primary">Ajouter nouveau
                                                        &rarr;</a>
                                                </div>
                                            </div>
                                            <div class="col-lg-4">
                                                <a href="{{ route('admin.frais-scolaires.index') }}" class="dropdown-item">
                                                    <div class="menu-item-icon">
                                                        <img src="{{ asset('assets/images/brand/app-store.png') }}"
                                                            alt="" class="img-fluid" />
                                                    </div>
                                                    <div class="menu-item-title">Frais scolaires</div>
                                                    <div class="menu-item-arrow">
                                                        <i class="feather-arrow-right"></i>
                                                    </div>
                                                </a>
                                                <a href="{{ route('admin.paiements.index') }}" class="dropdown-item">
                                                    <div class="menu-item-icon">
                                                        <img src="{{ asset('assets/images/brand/spotify.png') }}"
                                                            alt="" class="img-fluid" />
                                                    </div>
                                                    <div class="menu-item-title">Paiements</div>
                                                    <div class="menu-item-arrow">
                                                        <i class="feather-arrow-right"></i>
                                                    </div>
                                                </a>
                                                <a href="#" class="dropdown-item">
                                                    <div class="menu-item-icon">
                                                        <img src="{{ asset('assets/images/brand/figma.png') }}"
                                                            alt="" class="img-fluid" />
                                                    </div>
                                                    <div class="menu-item-title">Factures</div>
                                                    <div class="menu-item-arrow">
                                                        <i class="feather-arrow-right"></i>
                                                    </div>
                                                </a>
                                            </div>
                                            <div class="col-lg-4">
                                                <a href="{{ route('admin.rapports-finance.index') }}" class="dropdown-item">
                                                    <div class="menu-item-icon">
                                                        <img src="{{ asset('assets/images/brand/gmail.png') }}"
                                                            alt="" class="img-fluid" />
                                                    </div>
                                                    <div class="menu-item-title">Rapports financiers</div>
                                                    <div class="menu-item-arrow">
                                                        <i class="feather-arrow-right"></i>
                                                    </div>
                                                </a>
                                                <a href="{{ route('accueil.statistiques') }}" class="dropdown-item">
                                                    <div class="menu-item-icon">
                                                        <img src="assets/images/brand/dropbox.png" alt=""
                                                            class="img-fluid" />
                                                    </div>
                                                    <div class="menu-item-title">Statistiques</div>
                                                    <div class="menu-item-arrow">
                                                        <i class="feather-arrow-right"></i>
                                                    </div>
                                                </a>
                                                <a href="#" class="dropdown-item">
                                                    <div class="menu-item-icon">
                                                        <img src="assets/images/brand/google-drive.png" alt=""
                                                            class="img-fluid" />
                                                    </div>
                                                    <div class="menu-item-title">Exports</div>
                                                    <div class="menu-item-arrow">
                                                        <i class="feather-arrow-right"></i>
                                                    </div>
                                                </a>
                                            </div>
                                            <div class="col-lg-4">
                                                <a href="#" class="dropdown-item">
                                                    <div class="menu-item-icon">
                                                        <img src="assets/images/brand/facebook.png" alt=""
                                                            class="img-fluid" />
                                                    </div>
                                                    <div class="menu-item-title">Mobile Money</div>
                                                    <div class="menu-item-arrow">
                                                        <i class="feather-arrow-right"></i>
                                                    </div>
                                                </a>
                                                <a href="#" class="dropdown-item">
                                                    <div class="menu-item-icon">
                                                        <img src="assets/images/brand/pinterest.png" alt=""
                                                            class="img-fluid" />
                                                    </div>
                                                    <div class="menu-item-title">Virements</div>
                                                    <div class="menu-item-arrow">
                                                        <i class="feather-arrow-right"></i>
                                                    </div>
                                                </a>
                                                <a href="#" class="dropdown-item">
                                                    <div class="menu-item-icon">
                                                        <img src="assets/images/brand/instagram.png" alt=""
                                                            class="img-fluid" />
                                                    </div>
                                                    <div class="menu-item-title">Espèces</div>
                                                    <div class="menu-item-arrow">
                                                        <i class="feather-arrow-right"></i>
                                                    </div>
                                                </a>
                                            </div>
                                        </div>
                                        <hr class="border-top-dashed" />
                                        <p class="fs-13 text-muted mb-0">Besoin d'aide? Contactez notre <a
                                                href="#" class="fst-italic">centre de support</a></p>
                                    </div>
                                    <!--! [End] v-pills-financial !-->
                                    <!--! [Start] v-pills-reports !-->
                                    <div class="tab-pane fade" id="v-pills-reports" role="tabpanel">
                                        <div class="row g-4 align-items-center">
                                            <div class="col-xl-8">
                                                <div class="row g-4">
                                                    <div class="col-lg-4">
                                                        <h6 class="dropdown-item-title">Académiques</h6>
                                                        <a href="{{ route('admin.bulletins.index') }}" class="dropdown-item">Bulletins</a>
                                                        <a href="{{ route('admin.pourcentages.index') }}" class="dropdown-item">Classements</a>
                                                        <a href="{{ route('admin.absences-eleves.index') }}" class="dropdown-item">Absences</a>
                                                        <a href="#" class="dropdown-item">Sanctions</a>
                                                        <a href="{{ route('admin.evaluations.index') }}" class="dropdown-item">Notes par matière</a>
                                                    </div>
                                                    <div class="col-lg-4">
                                                        <h6 class="dropdown-item-title">Financiers</h6>
                                                        <a href="{{ route('admin.paiements.index') }}" class="dropdown-item">Paiements</a>
                                                        <a href="#" class="dropdown-item">Dettes</a>
                                                        <a href="#" class="dropdown-item">Recettes</a>
                                                        <a href="{{ route('accueil.statistiques') }}" class="dropdown-item">Statistiques</a>
                                                        <a href="#" class="dropdown-item">Exports</a>
                                                    </div>
                                                    <div class="col-lg-4">
                                                        <h6 class="dropdown-item-title">Administratifs</h6>
                                                        <a href="{{ route('admin.eleves.index') }}" class="dropdown-item">Effectifs</a>
                                                        <a href="{{ route('admin.enseignants.index') }}" class="dropdown-item">Personnel</a>
                                                        <a href="#" class="dropdown-item">Inventaire</a>
                                                        <a href="#" class="dropdown-item">Activités</a>
                                                        <a href="#" class="dropdown-item">Audit</a>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-xl-4">
                                                <div class="nxl-mega-menu-image">
                                                    <img src="assets/images/banner/1.jpg" alt=""
                                                        class="img-fluid" />
                                                </div>
                                                <div class="mt-4">
                                                    <a href="#" class="fs-13 fw-bold">Voir tous les rapports
                                                        &rarr;</a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <!--! [End] v-pills-reports !-->
                                </div>
                                <!--! [End] nxl-mega-menu-tabs-content !-->
                            </div>
                        </div>
                    </div>
                    <!--! [End] nxl-h-item nxl-mega-menu !-->
                </div>
                <!--! [End] nxl-lavel-mega-menu-wrapper !-->
            </div>
            <!--! [End] nxl-lavel-mega-menu !-->
        </div>
        <!--! [End] Header Left !-->
        <!--! [Start] Header Right !-->
        <div class="header-right ms-auto">
            <div class="d-flex align-items-center">
                <div class="dropdown nxl-h-item nxl-header-search">
                    <a href="javascript:void(0);" class="nxl-head-link me-0" data-bs-toggle="dropdown"
                        data-bs-auto-close="outside">
                        <i class="feather-search"></i>
                    </a>
                    <div class="dropdown-menu dropdown-menu-end nxl-h-dropdown nxl-search-dropdown">
                        <div class="input-group search-form">
                            <span class="input-group-text">
                                <i class="feather-search fs-6 text-muted"></i>
                            </span>
                            <input type="text" class="form-control search-input-field"
                                placeholder="Rechercher..." />
                            <span class="input-group-text">
                                <button type="button" class="btn-close"></button>
                            </span>
                        </div>
                        <div class="dropdown-divider mt-0"></div>
                        <div class="search-items-wrapper">
                            <div class="searching-for px-4 py-2">
                                <p class="fs-11 fw-medium text-muted">Je recherche...</p>
                                <div class="d-flex flex-wrap gap-1">
                                    <a href="{{ route('admin.eleves.index') }}"
                                        class="flex-fill border rounded py-1 px-2 text-center fs-11 fw-semibold">Élèves</a>
                                    <a href="{{ route('admin.enseignants.index') }}"
                                        class="flex-fill border rounded py-1 px-2 text-center fs-11 fw-semibold">Enseignants</a>
                                    <a href="{{ route('admin.classes.index') }}"
                                        class="flex-fill border rounded py-1 px-2 text-center fs-11 fw-semibold">Classes</a>
                                    <a href="{{ route('admin.evaluations.index') }}"
                                        class="flex-fill border rounded py-1 px-2 text-center fs-11 fw-semibold">Notes</a>
                                    <a href="{{ route('admin.paiements.index') }}"
                                        class="flex-fill border rounded py-1 px-2 text-center fs-11 fw-semibold">Paiements</a>
                                    <a href="{{ route('admin.bulletins.index') }}"
                                        class="flex-fill border rounded py-1 px-2 text-center fs-11 fw-semibold">Bulletins</a>
                                    <a href="{{ route('admin.parents.index') }}"
                                        class="flex-fill border rounded py-1 px-2 text-center fs-11 fw-semibold">Parents</a>
                                    <a href="#"
                                        class="flex-fill border rounded py-1 px-2 text-center fs-11 fw-semibold">Matériel</a>
                                    <a href="{{ route('admin.frais-scolaires.index') }}"
                                        class="flex-fill border rounded py-1 px-2 text-center fs-11 fw-semibold">Frais</a>
                                    <a href="{{ route('admin.rapports-finance.index') }}"
                                        class="flex-fill border rounded py-1 px-2 text-center fs-11 fw-semibold">Rapports</a>
                                    <a href="{{ route('admin.etablissements.index') }}"
                                        class="flex-fill border rounded py-1 px-2 text-center fs-11 fw-semibold">Paramètres</a>
                                </div>
                            </div>
                            <div class="dropdown-divider"></div>
                            <div class="recent-result px-4 py-2">
                                <h4 class="fs-13 fw-normal text-gray-600 mb-3">Récent <span
                                        class="badge small bg-gray-200 rounded ms-1 text-dark">3</span></h4>
                                <div class="d-flex align-items-center justify-content-between mb-4">
                                    <div class="d-flex align-items-center gap-3">
                                        <div class="avatar-text rounded">
                                            <i class="feather-users"></i>
                                        </div>
                                        <div>
                                            <a href="{{ route('admin.eleves.index') }}" class="font-body fw-bold d-block mb-1">Liste des élèves
                                                8ème</a>
                                            <p class="fs-11 text-muted mb-0">Accueil / élèves / liste</p>
                                        </div>
                                    </div>
                                    <div>
                                        <a href="javascript:void(0);" class="badge border rounded text-dark">/<i
                                                class="feather-command ms-1 fs-10"></i></a>
                                    </div>
                                </div>
                                <div class="d-flex align-items-center justify-content-between mb-4">
                                    <div class="d-flex align-items-center gap-3">
                                        <div class="avatar-text rounded">
                                            <i class="feather-dollar-sign"></i>
                                        </div>
                                        <div>
                                            <a href="{{ route('admin.paiements.index') }}" class="font-body fw-bold d-block mb-1">Paiements
                                                septembre</a>
                                            <p class="fs-11 text-muted mb-0">Accueil / finances / paiements</p>
                                        </div>
                                    </div>
                                    <div>
                                        <a href="javascript:void(0);" class="badge border rounded text-dark">N /<i
                                                class="feather-command ms-1 fs-10"></i></a>
                                    </div>
                                </div>
                                <div class="d-flex align-items-center justify-content-between">
                                    <div class="d-flex align-items-center gap-3">
                                        <div class="avatar-text rounded">
                                            <i class="feather-file-text"></i>
                                        </div>
                                        <div>
                                            <a href="{{ route('admin.bulletins.index') }}" class="font-body fw-bold d-block mb-1">Bulletins 1er
                                                trimestre</a>
                                            <p class="fs-11 text-muted mb-0">Accueil / académique / bulletins</p>
                                        </div>
                                    </div>
                                    <div>
                                        <a href="javascript:void(0);" class="badge border rounded text-dark">P /<i
                                                class="feather-command ms-1 fs-10"></i></a>
                                    </div>
                                </div>
                            </div>
                            <div class="dropdown-divider my-3"></div>
                            <div class="users-result px-4 py-2">
                                <h4 class="fs-13 fw-normal text-gray-600 mb-3">Utilisateurs <span
                                        class="badge small bg-gray-200 rounded ms-1 text-dark">5</span></h4>
                                <div class="d-flex align-items-center justify-content-between mb-4">
                                    <div class="d-flex align-items-center gap-3">
                                        <div class="avatar-image rounded">
                                            <img src="assets/images/avatar/1.png" alt="" class="img-fluid" />
                                        </div>
                                        <div>
                                            <a href="#" class="font-body fw-bold d-block mb-1">Mukendi
                                                Tshibangu</a>
                                            <p class="fs-11 text-muted mb-0">Élève - 8ème Scientifique</p>
                                        </div>
                                    </div>
                                    <a href="#" class="avatar-text avatar-md">
                                        <i class="feather-chevron-right"></i>
                                    </a>
                                </div>
                                <div class="d-flex align-items-center justify-content-between mb-4">
                                    <div class="d-flex align-items-center gap-3">
                                        <div class="avatar-image rounded">
                                            <img src="assets/images/avatar/2.png" alt="" class="img-fluid" />
                                        </div>
                                        <div>
                                            <a href="#" class="font-body fw-bold d-block mb-1">Professeur
                                                Kabasele</a>
                                            <p class="fs-11 text-muted mb-0">Mathématiques</p>
                                        </div>
                                    </div>
                                    <a href="#" class="avatar-text avatar-md">
                                        <i class="feather-chevron-right"></i>
                                    </a>
                                </div>
                                <div class="d-flex align-items-center justify-content-between mb-4">
                                    <div class="d-flex align-items-center gap-3">
                                        <div class="avatar-image rounded">
                                            <img src="assets/images/avatar/3.png" alt="" class="img-fluid" />
                                        </div>
                                        <div>
                                            <a href="#" class="font-body fw-bold d-block mb-1">Directeur
                                                Ilunga</a>
                                            <p class="fs-11 text-muted mb-0">Direction</p>
                                        </div>
                                    </div>
                                    <a href="#" class="avatar-text avatar-md">
                                        <i class="feather-chevron-right"></i>
                                    </a>
                                </div>
                            </div>
                            <div class="dropdown-divider my-3"></div>
                            <div class="file-result px-4 py-2">
                                <h4 class="fs-13 fw-normal text-gray-600 mb-3">Fichiers <span
                                        class="badge small bg-gray-200 rounded ms-1 text-dark">3</span></h4>
                                <div class="d-flex align-items-center justify-content-between mb-4">
                                    <div class="d-flex align-items-center gap-3">
                                        <div class="avatar-image bg-gray-200 rounded">
                                            <img src="assets/images/file-icons/pdf.png" alt=""
                                                class="img-fluid" />
                                        </div>
                                        <div>
                                            <a href="#" class="font-body fw-bold d-block mb-1">Liste des élèves
                                                2024</a>
                                            <p class="fs-11 text-muted mb-0">12.85 MB</p>
                                        </div>
                                    </div>
                                    <a href="#" class="avatar-text avatar-md">
                                        <i class="feather-download"></i>
                                    </a>
                                </div>
                                <div class="d-flex align-items-center justify-content-between mb-4">
                                    <div class="d-flex align-items-center gap-3">
                                        <div class="avatar-image bg-gray-200 rounded">
                                            <img src="assets/images/file-icons/excel.png" alt=""
                                                class="img-fluid" />
                                        </div>
                                        <div>
                                            <a href="#" class="font-body fw-bold d-block mb-1">Notes trimestre
                                                1</a>
                                            <p class="fs-11 text-muted mb-0">8.42 MB</p>
                                        </div>
                                    </div>
                                    <a href="#" class="avatar-text avatar-md">
                                        <i class="feather-download"></i>
                                    </a>
                                </div>
                                <div class="d-flex align-items-center justify-content-between mb-0">
                                    <div class="d-flex align-items-center gap-3">
                                        <div class="avatar-image bg-gray-200 rounded">
                                            <img src="assets/images/file-icons/pdf.png" alt=""
                                                class="img-fluid" />
                                        </div>
                                        <div>
                                            <a href="#" class="font-body fw-bold d-block mb-1">Rapport financier
                                                septembre</a>
                                            <p class="fs-11 text-muted mb-0">5.67 MB</p>
                                        </div>
                                    </div>
                                    <a href="#" class="avatar-text avatar-md">
                                        <i class="feather-download"></i>
                                    </a>
                                </div>
                            </div>
                            <div class="dropdown-divider mt-3 mb-0"></div>
                            <a href="#" class="p-3 fs-10 fw-bold text-uppercase text-center d-block">Voir
                                plus</a>
                        </div>
                    </div>
                </div>
                <div class="dropdown nxl-h-item nxl-header-language d-none d-sm-flex">
                    <a href="javascript:void(0);" class="nxl-head-link me-0 nxl-language-link"
                        data-bs-toggle="dropdown" data-bs-auto-close="outside">
                        <img src="assets/vendors/img/flags/4x3/fr.svg" alt="" class="img-fluid wd-20" />
                    </a>
                    <div class="dropdown-menu dropdown-menu-end nxl-h-dropdown nxl-language-dropdown">
                        <div class="dropdown-divider mt-0"></div>
                        <div class="language-items-wrapper">
                            <div class="select-language px-4 py-2 hstack justify-content-between gap-4">
                                <div class="lh-lg">
                                    <h6 class="mb-0">Sélectionner la langue</h6>
                                    <p class="fs-11 text-muted mb-0">3 langues disponibles!</p>
                                </div>
                                <a href="javascript:void(0);" class="avatar-text avatar-md" data-bs-toggle="tooltip"
                                    title="Ajouter langue">
                                    <i class="feather-plus"></i>
                                </a>
                            </div>
                            <div class="dropdown-divider"></div>
                            <div class="row px-4 pt-3">
                                <div class="col-sm-4 col-6 language_select active">
                                    <a href="javascript:void(0);" class="d-flex align-items-center gap-2">
                                        <div class="avatar-image avatar-sm"><img
                                                src="assets/vendors/img/flags/1x1/fr.svg" alt=""
                                                class="img-fluid" /></div>
                                        <span>Français</span>
                                    </a>
                                </div>
                                <div class="col-sm-4 col-6 language_select">
                                    <a href="javascript:void(0);" class="d-flex align-items-center gap-2">
                                        <div class="avatar-image avatar-sm"><img
                                                src="assets/vendors/img/flags/1x1/en.svg" alt=""
                                                class="img-fluid" /></div>
                                        <span>Anglais</span>
                                    </a>
                                </div>
                                <div class="col-sm-4 col-6 language_select">
                                    <a href="javascript:void(0);" class="d-flex align-items-center gap-2">
                                        <div class="avatar-image avatar-sm"><img
                                                src="{{ asset('assets/vendors/img/flags/1x1/cd.svg') }}"
                                                alt="" class="img-fluid" /></div>
                                        <span>Swahili</span>
                                    </a>
                                </div>
                                <div class="col-sm-4 col-6 language_select">
                                    <a href="javascript:void(0);" class="d-flex align-items-center gap-2">
                                        <div class="avatar-image avatar-sm"><img
                                                src="assets/vendors/img/flags/1x1/cd.svg" alt=""
                                                class="img-fluid" /></div>
                                        <span>Lingala</span>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="nxl-h-item d-none d-sm-flex">
                    <div class="full-screen-switcher">
                        <a href="javascript:void(0);" class="nxl-head-link me-0"
                            onclick="$('body').fullScreenHelper('toggle');">
                            <i class="feather-maximize maximize"></i>
                            <i class="feather-minimize minimize"></i>
                        </a>
                    </div>
                </div>
                <div class="nxl-h-item dark-light-theme">
                    <a href="javascript:void(0);" class="nxl-head-link me-0 dark-button">
                        <i class="feather-moon"></i>
                    </a>
                    <a href="javascript:void(0);" class="nxl-head-link me-0 light-button" style="display: none">
                        <i class="feather-sun"></i>
                    </a>
                </div>
                <div class="dropdown nxl-h-item">
                    <a href="javascript:void(0);" class="nxl-head-link me-0" data-bs-toggle="dropdown"
                        role="button" data-bs-auto-close="outside">
                        <i class="feather-clock"></i>
                        <span class="badge bg-success nxl-h-badge">2</span>
                    </a>
                    <div class="dropdown-menu dropdown-menu-end nxl-h-dropdown nxl-timesheets-menu">
                        <div class="d-flex justify-content-between align-items-center timesheets-head">
                            <h6 class="fw-bold text-dark mb-0">Calendrier</h6>
                            <a href="javascript:void(0);" class="fs-11 text-success text-end ms-auto"
                                data-bs-toggle="tooltip" title="Événements à venir">
                                <i class="feather-calendar"></i>
                                <span>3 à venir</span>
                            </a>
                        </div>
                        <div class="d-flex justify-content-between align-items-center flex-column timesheets-body">
                            <i class="feather-calendar fs-1 mb-4"></i>
                            <p class="text-muted">Aucun événement aujourd'hui!</p>
                            <a href="{{ route('admin.evenements.index') }}" class="btn btn-sm btn-primary">Voir calendrier</a>
                        </div>
                        <div class="text-center timesheets-footer">
                            <a href="{{ route('admin.evenements.index') }}" class="fs-13 fw-semibold text-dark">Tous les événements</a>
                        </div>
                    </div>
                </div>
                <div class="dropdown nxl-h-item">
                    <a class="nxl-head-link me-3" data-bs-toggle="dropdown" href="#" role="button"
                        data-bs-auto-close="outside">
                        <i class="feather-bell"></i>
                        <span class="badge bg-danger nxl-h-badge">3</span>
                    </a>
                    <div class="dropdown-menu dropdown-menu-end nxl-h-dropdown nxl-notifications-menu">
                        <div class="d-flex justify-content-between align-items-center notifications-head">
                            <h6 class="fw-bold text-dark mb-0">Notifications</h6>
                            <a href="javascript:void(0);" class="fs-11 text-success text-end ms-auto"
                                data-bs-toggle="tooltip" title="Marquer comme lu">
                                <i class="feather-check"></i>
                                <span>Marquer comme lu</span>
                            </a>
                        </div>
                        <div class="notifications-item">
                            <img src="{{ asset('assets/images/avatar/2.png') }}" alt=""
                                class="rounded me-3 border" />
                            <div class="notifications-desc">
                                <a href="#" class="font-body text-truncate-2-line"> <span
                                        class="fw-semibold text-dark">Rappel paiement</span> Paiement des frais
                                    septembre attendu</a>
                                <div class="d-flex justify-content-between align-items-center">
                                    <div class="notifications-date text-muted border-bottom border-bottom-dashed">2
                                        minutes</div>
                                    <div class="d-flex align-items-center float-end gap-2">
                                        <a href="javascript:void(0);"
                                            class="d-block wd-8 ht-8 rounded-circle bg-gray-300"
                                            data-bs-toggle="tooltip" title="Marquer comme lu"></a>
                                        <a href="javascript:void(0);" class="text-danger" data-bs-toggle="tooltip"
                                            title="Supprimer">
                                            <i class="feather-x fs-12"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="notifications-item">
                            <img src="{{ asset('assets/images/avatar/3.png') }}" alt=""
                                class="rounded me-3 border" />
                            <div class="notifications-desc">
                                <a href="#" class="font-body text-truncate-2-line"> <span
                                        class="fw-semibold text-dark">Réunion parents</span> Réunion
                                    parents-enseignants vendredi</a>
                                <div class="d-flex justify-content-between align-items-center">
                                    <div class="notifications-date text-muted border-bottom border-bottom-dashed">36
                                        minutes</div>
                                    <div class="d-flex align-items-center float-end gap-2">
                                        <a href="javascript:void(0);"
                                            class="d-block wd-8 ht-8 rounded-circle bg-gray-300"
                                            data-bs-toggle="tooltip" title="Marquer comme lu"></a>
                                        <a href="javascript:void(0);" class="text-danger" data-bs-toggle="tooltip"
                                            title="Supprimer">
                                            <i class="feather-x fs-12"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="notifications-item">
                            <img src="assets/images/avatar/4.png" alt="" class="rounded me-3 border" />
                            <div class="notifications-desc">
                                <a href="#" class="font-body text-truncate-2-line"> <span
                                        class="fw-semibold text-dark">Bulletins prêts</span> Bulletins 1er trimestre
                                    disponibles</a>
                                <div class="d-flex justify-content-between align-items-center">
                                    <div class="notifications-date text-muted border-bottom border-bottom-dashed">53
                                        minutes</div>
                                    <div class="d-flex align-items-center float-end gap-2">
                                        <a href="javascript:void(0);"
                                            class="d-block wd-8 ht-8 rounded-circle bg-gray-300"
                                            data-bs-toggle="tooltip" title="Marquer comme lu"></a>
                                        <a href="javascript:void(0);" class="text-danger" data-bs-toggle="tooltip"
                                            title="Supprimer">
                                            <i class="feather-x fs-12"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="text-center notifications-footer">
                            <a href="{{ route('accueil.notifications') }}" class="fs-13 fw-semibold text-dark">Toutes les notifications</a>
                        </div>
                    </div>
                </div>
                <div class="dropdown nxl-h-item">
                    <a href="javascript:void(0);" data-bs-toggle="dropdown" role="button"
                        data-bs-auto-close="outside">
                        <img src="assets/images/avatar/1.png" alt="user-image"
                            class="img-fluid user-avtar me-0" />
                    </a>
                    <div class="dropdown-menu dropdown-menu-end nxl-h-dropdown nxl-user-dropdown">
                        <div class="dropdown-header">
                            <div class="d-flex align-items-center">
                                <img src="assets/images/avatar/1.png" alt="user-image"
                                    class="img-fluid user-avtar" />
                                <div>
                                    <h6 class="text-dark mb-0">Administrateur <span
                                            class="badge bg-soft-success text-success ms-1">ADMIN</span></h6>
                                    <span class="fs-12 fw-medium text-muted">admin@schoolapprdc.cd</span>
                                </div>
                            </div>
                        </div>
                        <div class="dropdown">
                            <a href="javascript:void(0);" class="dropdown-item" data-bs-toggle="dropdown">
                                <span class="hstack">
                                    <i
                                        class="wd-10 ht-10 border border-2 border-gray-1 bg-success rounded-circle me-2"></i>
                                    <span>En ligne</span>
                                </span>
                                <i class="feather-chevron-right ms-auto me-0"></i>
                            </a>
                            <div class="dropdown-menu">
                                <a href="javascript:void(0);" class="dropdown-item">
                                    <span class="hstack">
                                        <i
                                            class="wd-10 ht-10 border border-2 border-gray-1 bg-warning rounded-circle me-2"></i>
                                        <span>Absent</span>
                                    </span>
                                </a>
                                <a href="javascript:void(0);" class="dropdown-item">
                                    <span class="hstack">
                                        <i
                                            class="wd-10 ht-10 border border-2 border-gray-1 bg-success rounded-circle me-2"></i>
                                        <span>En ligne</span>
                                    </span>
                                </a>
                                <a href="javascript:void(0);" class="dropdown-item">
                                    <span class="hstack">
                                        <i
                                            class="wd-10 ht-10 border border-2 border-gray-1 bg-danger rounded-circle me-2"></i>
                                        <span>Occupé</span>
                                    </span>
                                </a>
                            </div>
                        </div>
                        <div class="dropdown-divider"></div>
                        <a href="#" class="dropdown-item">
                            <i class="feather-user"></i>
                            <span>Profil</span>
                        </a>
                        <a href="#" class="dropdown-item">
                            <i class="feather-activity"></i>
                            <span>Activité</span>
                        </a>
                        <a href="#" class="dropdown-item">
                            <i class="feather-settings"></i>
                            <span>Paramètres</span>
                        </a>
                        <div class="dropdown-divider"></div>
                        <a href="#" class="dropdown-item">
                            <i class="feather-log-out"></i>
                            <span>Déconnexion</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
        <!--! [End] Header Right !-->
    </div>
</header>
<!--! ================================================================ !-->
<!--! [End] Header !-->
<!--! ================================================================ !-->