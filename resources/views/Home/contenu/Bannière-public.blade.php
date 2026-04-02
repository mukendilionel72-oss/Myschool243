<!-- start banner Area -->
@php
    $plateforme = App\Models\Plateforme::first();
    
    // Données pour l'effet machine à écrire
    $titles = [
        'Facture',
        $facture->numero_facture,
        'Paiement',
        'Détails'
    ];
    
    $descriptions = [
        'Consultez les détails complets de votre facture',
        'N° ' . $facture->numero_facture,
        'Montant: ' . number_format($facture->montant_ttc, 0, ',', ' ') . ' ' . ($facture->devise->code ?? 'CDF'),
        'Date d\'échéance: ' . $facture->date_echeance->format('d/m/Y')
    ];
@endphp

<section class="banner-area relative" id="home"
    @if($plateforme && $plateforme->banner_url)
        style="background-image: url('{{ asset($plateforme->banner_url) }}'); background-size: cover; background-position: center center; background-repeat: no-repeat;"
    @endif
>
    <div class="overlay overlay-bg"></div>
    <div class="container">
        <div class="row fullscreen d-flex align-items-center justify-content-between">
            <div class="banner-content col-lg-9 col-md-12">
                <h1 class="text-uppercase">
                    <span class="static-text">Détails de la</span>
                    <span class="typing-text" id="typing-text"></span>
                </h1>
                <p class="pt-10 pb-10">
                    <span class="typing-description" id="typing-description"></span>
                </p>
                <a href="{{ route('admin.factures.index') }}" class="primary-btn text-uppercase">
                    <i class="fa fa-arrow-left me-2"></i> Retour aux factures
                </a>
            </div>
        </div>
    </div>
</section>
<!-- End banner Area -->

<style>
    .banner-area {
        position: relative;
        background-size: cover;
        background-position: center center;
        background-repeat: no-repeat;
        min-height: 50vh;
    }
    
    .static-text {
        color: #fff;
        font-weight: 600;
    }
    
    .typing-text {
        color: #ffd700;
        font-weight: 800;
        text-shadow: 0 0 10px rgba(255, 215, 0, 0.5);
        position: relative;
    }
    
    .typing-text::after {
        content: '|';
        position: absolute;
        right: -5px;
        color: #fff;
        animation: blink 0.7s infinite;
    }
    
    .typing-description {
        color: #fff;
        font-size: 18px;
        position: relative;
    }
    
    .typing-description::after {
        content: '|';
        position: absolute;
        margin-left: 2px;
        color: #fff;
        animation: blink 0.7s infinite;
    }
    
    @keyframes blink {
        0%, 100% { opacity: 1; }
        50% { opacity: 0; }
    }
    
    /* Overlay pour assombrir l'image de fond */
    .overlay-bg {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.6);
        z-index: 1;
    }
    
    .banner-content {
        position: relative;
        z-index: 2;
    }
    
    .primary-btn {
        display: inline-block;
        background: #3454d1;
        color: #fff;
        padding: 12px 30px;
        border-radius: 30px;
        transition: all 0.3s ease;
        text-decoration: none;
        font-weight: 600;
    }
    
    .primary-btn:hover {
        background: #1e3a8a;
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(52, 84, 209, 0.3);
    }
    
    /* Responsive */
    @media (max-width: 768px) {
        .banner-area {
            min-height: 40vh;
        }
        .banner-content h1 {
            font-size: 1.5rem;
        }
        .typing-description {
            font-size: 14px;
        }
        .primary-btn {
            padding: 8px 20px;
            font-size: 12px;
        }
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Données dynamiques depuis PHP
        const titles = @json($titles);
        const descriptions = @json($descriptions);
        
        // Éléments DOM
        const titleElement = document.getElementById('typing-text');
        const descElement = document.getElementById('typing-description');
        
        let textIndex = 0;
        let charIndex = 0;
        let isDeleting = false;
        let isPaused = false;
        let currentTitle = titles[0];
        let currentDesc = descriptions[0];
        
        function typeEffect() {
            currentTitle = titles[textIndex];
            currentDesc = descriptions[textIndex];
            
            // ÉTAPE 1: ÉCRITURE
            if (!isDeleting && !isPaused) {
                // Écrire lettre par lettre
                if (charIndex < currentTitle.length) {
                    titleElement.textContent = currentTitle.substring(0, charIndex + 1);
                }
                if (charIndex < currentDesc.length) {
                    descElement.textContent = currentDesc.substring(0, charIndex + 1);
                }
                charIndex++;
                
                // Vérifier si l'écriture est terminée
                if (charIndex >= currentTitle.length && charIndex >= currentDesc.length) {
                    isPaused = true; // Mettre en pause
                    setTimeout(() => {
                        isDeleting = true; // Passer en mode effacement
                        isPaused = false;
                    }, 3000); // Pause de 3 secondes
                }
                
                setTimeout(typeEffect, 80); // Vitesse d'écriture
            }
            
            // ÉTAPE 2: EFFACEMENT
            else if (isDeleting && !isPaused) {
                // Effacer lettre par lettre
                if (charIndex > 0) {
                    charIndex--;
                    titleElement.textContent = currentTitle.substring(0, charIndex);
                    descElement.textContent = currentDesc.substring(0, charIndex);
                }
                
                // Vérifier si l'effacement est terminé
                if (charIndex === 0) {
                    isPaused = true; // Mettre en pause
                    setTimeout(() => {
                        isDeleting = false; // Repasser en mode écriture
                        isPaused = false;
                        // Passer au texte suivant
                        textIndex = (textIndex + 1) % titles.length;
                    }, 500); // Pause de 0.5 seconde
                }
                
                setTimeout(typeEffect, 50); // Vitesse d'effacement (plus rapide)
            }
            
            // ÉTAT DE PAUSE
            else {
                setTimeout(typeEffect, 100);
            }
        }
        
        // Démarrer l'effet
        if (titleElement && descElement) {
            setTimeout(typeEffect, 500); // Délai initial
        }
        
        // Gestion de l'image de fond dynamique
        const bannerArea = document.querySelector('.banner-area');
        const bgImage = @json($plateforme && $plateforme->banner_url ? asset($plateforme->banner_url) : null);
        
        if (bannerArea && bgImage) {
            bannerArea.style.backgroundImage = `url('${bgImage}')`;
            bannerArea.style.backgroundSize = 'cover';
            bannerArea.style.backgroundPosition = 'center center';
            bannerArea.style.backgroundRepeat = 'no-repeat';
        }
        
        // Gestion du message de succès/erreur en session (optionnel)
        @if(session('success'))
            const successMsg = '{{ session('success') }}';
            if (successMsg) {
                console.log('✅ Succès:', successMsg);
            }
        @endif
        
        @if(session('error'))
            const errorMsg = '{{ session('error') }}';
            if (errorMsg) {
                console.error('❌ Erreur:', errorMsg);
            }
        @endif
    });
</script>