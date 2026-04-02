<!-- start footer Area -->		
<footer class="footer-area section-gap">
    @php
        $plateforme = App\Models\Plateforme::first();
    @endphp
    
    <div class="container">
        <div class="row">
            <div class="col-lg-2 col-md-6 col-sm-6">
                <div class="single-footer-widget">
                    <h4>SchoolApp RDC</h4>
                    <ul>
                        <li><a href="#" style="text-decoration: none;">À propos</a></li>
                        <li><a href="#" style="text-decoration: none;">Contact</a></li>
                        <li><a href="#" style="text-decoration: none;">Nos offres</a></li>
                        <li><a href="#" style="text-decoration: none;">Créer mon école</a></li>
                    </ul>								
                </div>
            </div>
            <div class="col-lg-2 col-md-6 col-sm-6">
                <div class="single-footer-widget">
                    <h4>Liens rapides</h4>
                    <ul>
                        <li><a href="#" style="text-decoration: none;">FAQ</a></li>
                        <li><a href="#" style="text-decoration: none;">Blog</a></li>
                        <li><a href="#" style="text-decoration: none;">Connexion</a></li>
                        <li><a href="#" style="text-decoration: none;">Mentions légales</a></li>
                    </ul>								
                </div>
            </div>
            <div class="col-lg-2 col-md-6 col-sm-6">
                <div class="single-footer-widget">
                    <h4>Informations</h4>
                    <ul>
                        <li><a href="#" style="text-decoration: none;">Confidentialité</a></li>
                        <li><a href="#" style="text-decoration: none;">CGU</a></li>
                        <li><a href="#" style="text-decoration: none;">Cookies</a></li>
                        <li><a href="#" style="text-decoration: none;">Accessibilité</a></li>
                    </ul>								
                </div>
            </div>
            <div class="col-lg-2 col-md-6 col-sm-6">
                <div class="single-footer-widget">
                    <h4>Ressources</h4>
                    <ul>
                        <li><a href="#" style="text-decoration: none;">Guides</a></li>
                        <li><a href="#" style="text-decoration: none;">Tutoriels</a></li>
                        <li><a href="#" style="text-decoration: none;">Support</a></li>
                        <li><a href="#" style="text-decoration: none;">Forum</a></li>
                    </ul>								
                </div>
            </div>																		
            <div class="col-lg-4 col-md-6 col-sm-6">
                <div class="single-footer-widget">
                    <h4>Newsletter</h4>
                    <p>Restez informé des dernières actualités</p>
                    <div class="" id="mc_embed_signup">
                        <form target="_blank" action="#" method="get">
                            <div class="input-group">
                                <input type="text" class="form-control" name="EMAIL" 
                                       placeholder="Votre adresse email" 
                                       onfocus="this.placeholder = ''" 
                                       onblur="this.placeholder = 'Votre adresse email'" 
                                       required="" type="email">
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
        
        {{-- PIED DE PAGE AVEC INFOS DE LA BD --}}
        <div class="footer-bottom row align-items-center justify-content-between">
            <p class="footer-text m-0 col-lg-6 col-md-12 text-white" style="text-decoration: none;">
                Copyright &copy; <script>document.write(new Date().getFullYear());</script> 
                <strong>{{ $plateforme->nom ?? 'SchoolApp RDC' }}</strong>. 
                Tous droits réservés.
                @if($plateforme->sigle)
                    <br><small>{{ $plateforme->sigle }}</small>
                @endif
            </p>
            
            {{-- RÉSEAUX SOCIAUX DEPUIS LA BD --}}
            <div class="col-lg-6 col-sm-12 footer-social">
                @if($plateforme->facebook_url)
                    <a href="{{ $plateforme->facebook_url }}" target="_blank" class="facebook" title="Facebook" style="text-decoration: none;">
                        <i class="fa fa-facebook"></i>
                    </a>
                @endif
                
                @if($plateforme->twitter_url)
                    <a href="{{ $plateforme->twitter_url }}" target="_blank" class="twitter" title="Twitter" style="text-decoration: none;">
                        <i class="fa fa-twitter"></i>
                    </a>
                @endif
                
                @if($plateforme->linkedin_url)
                    <a href="{{ $plateforme->linkedin_url }}" target="_blank" class="linkedin" title="LinkedIn" style="text-decoration: none;">
                        <i class="fa fa-linkedin"></i>
                    </a>
                @endif
                
                @if($plateforme->whatsapp_url)
                    <a href="{{ $plateforme->whatsapp_url }}" target="_blank" class="whatsapp" title="WhatsApp" style="text-decoration: none;">
                        <i class="fa fa-whatsapp"></i>
                    </a>
                @endif
                
                {{-- Si vous voulez ajouter YouTube plus tard --}}
                {{-- 
                @if($plateforme->youtube_url)
                    <a href="{{ $plateforme->youtube_url }}" target="_blank" class="youtube" title="YouTube" style="text-decoration: none;">
                        <i class="fa fa-youtube-play"></i>
                    </a>
                @endif
                --}}
            </div>
        </div>						
    </div>
</footer>	
<!-- End footer Area -->

<style>
    .footer-social a {
        color: #fff;
        margin: 0 10px;
        font-size: 20px;
        transition: all 0.3s;
        display: inline-block;
        text-decoration: none;
    }
    
    .footer-social a:hover {
        transform: translateY(-3px);
    }
    
    .footer-social a.facebook:hover { color: #3b5998; }
    .footer-social a.twitter:hover { color: #1da1f2; }
    .footer-social a.linkedin:hover { color: #0077b5; }
    .footer-social a.whatsapp:hover { color: #25d366; }
    
    /* Enlever le soulignement de tous les liens du footer */
    .single-footer-widget ul li a {
        text-decoration: none;
    }
    
    .footer-text {
        text-decoration: none;
    }
</style>
<!-- Ajout des CDN Font Awesome (versions récentes) -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
<link rel="stylesheet" href="https://cdn.linearicons.com/free/1.0.0/icon-font.min.css">