<!-- start footer Area -->
<footer class="footer-area section-gap">
    <div class="container">
        <div class="row">
            <div class="col-lg-2 col-md-6 col-sm-6">
                <div class="single-footer-widget">
                    <h4>Notre école</h4>
                    <ul>
                        <li><a href="{{ route('accueil.ecole') }}#presentation">Présentation</a></li>
                        <li><a href="{{ route('accueil.ecole') }}#historique">Historique</a></li>
                        <li><a href="{{ route('accueil.ecole') }}#mission">Mission & Vision</a></li>
                        <li><a href="{{ route('accueil.ecole') }}#reglement">Règlement intérieur</a></li>
                    </ul>
                </div>
            </div>
            <div class="col-lg-2 col-md-6 col-sm-6">
                <div class="single-footer-widget">
                    <h4>Liens rapides</h4>
                    <ul>
                        <li><a href="{{ route('accueil.admission') }}">Inscriptions</a></li>
                        <li><a href="{{ route('accueil.calendrier') }}">Calendrier scolaire</a></li>
                        <li><a href="{{ route('accueil.pedagogie') }}#frais">Frais scolaires</a></li>
                        <li><a href="{{ route('accueil.contact') }}">Contact</a></li>
                    </ul>
                </div>
            </div>
            <div class="col-lg-2 col-md-6 col-sm-6">
                <div class="single-footer-widget">
                    <h4>Ressources</h4>
                    <ul>
                        <li><a href="{{ route('accueil.actu') }}">Actualités</a></li>
                        <li><a href="#">FAQ</a></li>
                        <li><a href="#">Galerie</a></li>
                        <li><a href="{{ route('offres.plans') }}">Nos offres</a></li>
                    </ul>
                </div>
            </div>
            <div class="col-lg-2 col-md-6 col-sm-6">
                <div class="single-footer-widget">
                    <h4>Espaces</h4>
                    <ul>
                        @auth
                            @php
                                $user = Auth::user();
                                $roleCode = optional($user->role)->code_role ?? '';
                                $isSuperAdmin = ($roleCode === 'SUPER_ADMIN');
                            @endphp
                            
                            {{-- Espace selon le rôle de l'utilisateur connecté --}}
                            @if($isSuperAdmin)
                                {{-- SUPER ADMIN --}}
                                <li><a href="{{ route('dashboard.super-admin.index') }}"><i class="fa fa-dashboard"></i> Dashboard Super Admin</a></li>
                                <li><a href="{{ route('dashboard.super-admin.etablissements.index') }}"><i class="fa fa-building"></i> Établissements</a></li>
                                <li><a href="{{ route('dashboard.super-admin.paiements-souscriptions.index') }}"><i class="fa fa-file-text"></i> Souscriptions</a></li>
                                <li><a href="{{ route('dashboard.super-admin.statistiques.index') }}"><i class="fa fa-bar-chart"></i> Statistiques</a></li>
                            
                            @elseif($user->role_id == 1)
                                {{-- Élève --}}
                                <li><a href="#"><i class="fa fa-graduation-cap"></i> Mon espace élève</a></li>
                                <li><a href="#"><i class="fa fa-book"></i> Mes cours</a></li>
                                <li><a href="#"><i class="fa fa-star"></i> Mes notes</a></li>
                            
                            @elseif($user->role_id == 2)
                                {{-- Enseignant --}}
                                <li><a href="#"><i class="fa fa-chalkboard-teacher"></i> Mon espace enseignant</a></li>
                                <li><a href="#"><i class="fa fa-users"></i> Mes classes</a></li>
                                <li><a href="#"><i class="fa fa-tasks"></i> Saisie des notes</a></li>
                            
                            @elseif($user->role_id == 3)
                                {{-- Parent --}}
                                <li><a href="#"><i class="fa fa-users"></i> Mon espace parent</a></li>
                                <li><a href="#"><i class="fa fa-child"></i> Mes enfants</a></li>
                                <li><a href="#"><i class="fa fa-money"></i> Paiements</a></li>
                            
                            @else
                                {{-- Administration (tous les rôles admin) --}}
                                <li><a href="#"><i class="fa fa-building"></i> Mon espace administration</a></li>
                                <li><a href="#"><i class="fa fa-dashboard"></i> Tableau de bord</a></li>
                                <li><a href="#"><i class="fa fa-cog"></i> Gestion</a></li>
                            @endif
                            
                            {{-- Liens communs à tous les connectés --}}
                            <li><a href="#"><i class="fa fa-bell"></i> Notifications</a></li>
                            <li><a href="#"><i class="fa fa-envelope"></i> Messages</a></li>
                            
                        @else
                            {{-- Si non connecté --}}
                            <li><a href="{{ route('login') }}"><i class="fa fa-sign-in"></i> Se connecter</a></li>
                            <li><a href="{{ route('offres.plans') }}"><i class="fa fa-cubes"></i> Voir nos offres</a></li>
                            <li><a href="{{ route('offres.inscription') }}"><i class="fa fa-plus-circle"></i> Inscription école</a></li>
                            <li class="divider"></li>
                            <li><a href="#"><i class="fa fa-users"></i> Espace Parents</a></li>
                            <li><a href="#"><i class="fa fa-graduation-cap"></i> Espace Élèves</a></li>
                            <li><a href="#"><i class="fa fa-chalkboard-teacher"></i> Espace Enseignants</a></li>
                            <li><a href="#"><i class="fa fa-building"></i> Espace Administration</a></li>
                        @endauth
                    </ul>
                </div>
            </div>
            <div class="col-lg-4 col-md-6 col-sm-6">
                <div class="single-footer-widget">
                    <h4>Newsletter</h4>
                    <p>Restez informé des dernières actualités de l'école</p>
                    <div class="" id="mc_embed_signup">
                        <form target="_blank" action="#" method="get">
                            <div class="input-group">
                                <input type="text" class="form-control" name="EMAIL"
                                    placeholder="Votre adresse email" onfocus="this.placeholder = ''"
                                    onblur="this.placeholder = 'Votre adresse email'" required="" type="email">
                                <div class="input-group-btn">
                                    <button class="btn btn-default" type="submit">
                                        <span class="lnr lnr-arrow-right"></span>
                                    </button>
                                </div>
                                <div class="info"></div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <div class="footer-bottom row align-items-center justify-content-between">
            <p class="footer-text m-0 col-lg-6 col-md-12">
                Copyright &copy; <script>document.write(new Date().getFullYear());</script> 
                <strong>SchoolApp RDC</strong>. Tous droits réservés. 
                | Propulsé avec <i class="fa fa-heart-o" aria-hidden="true"></i> pour l'éducation en RDC
            </p>
            <div class="col-lg-6 col-sm-12 footer-social">
                <a href="#"><i class="fa fa-facebook"></i></a>
                <a href="#"><i class="fa fa-twitter"></i></a>
                <a href="#"><i class="fa fa-whatsapp"></i></a>
                <a href="#"><i class="fa fa-youtube-play"></i></a>
            </div>
        </div>
    </div>
</footer>
<!-- End footer Area -->

<style>
    .divider {
        height: 1px;
        background: #ddd;
        margin: 8px 0;
    }
    .footer-area ul li a i {
        margin-right: 8px;
        width: 18px;
        text-align: center;
    }
    .footer-area ul li a:hover {
        padding-left: 5px;
        color: #007bff;
        transition: all 0.3s;
    }
</style>