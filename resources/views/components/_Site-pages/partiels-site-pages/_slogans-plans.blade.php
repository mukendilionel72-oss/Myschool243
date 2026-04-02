<!-- start banner Area -->
<section class="banner-area relative about-banner pt-5" id="home" 
    @if($plateforme->banner_url)
        style="background-image: url('{{ $plateforme->banner_url }}'); background-size: cover; background-position: center top; background-repeat: no-repeat;"
    @endif
>
    @php
        $plateforme = App\Models\Plateforme::first();
    @endphp
    
    <div class="overlay overlay-bg pt-5"></div>
    <div class="container pt-5">				
        <div class="row d-flex align-items-center justify-content-center">
            <div class="about-content col-lg-12 ">
                {{-- TITRE PRINCIPAL --}}
                <h1 class="text-white pt-5">
                    {{ $plateforme->nom ?? 'SchoolApp RDC' }}
                </h1>
                
                {{-- SLOGAN DYNAMIQUE --}}
                <h3 class="text-white mt-3">
                    @if($plateforme->slogan)
                        {{ $plateforme->slogan }}
                    @else
                        La gestion scolaire simplifiée pour les écoles congolaises
                    @endif
                </h3>
                
                {{-- PETITE DESCRIPTION (optionnel) --}}
                @if($plateforme->description)
                    <p class="text-white mt-4">
                        {{ Str::limit($plateforme->description, 150) }}
                    </p>
                @endif
            </div>	
        </div>
    </div>
</section>
<!-- End banner Area -->

<style>
    /* Assurer que l'image est bien positionnée */
    .banner-area {
        position: relative;
        background-size: cover;
        background-position: center top;
        background-repeat: no-repeat;
    }
    
    .about-content h1 {
        font-size: 48px;
        font-weight: 700;
        margin-bottom: 20px;
        animation: fadeInDown 1s ease-in-out;
    }
    
    .about-content h3 {
        font-size: 24px;
        font-weight: 400;
        animation: fadeInUp 1s ease-in-out 0.3s both;
    }
    
    .about-content p {
        font-size: 16px;
        max-width: 600px;
        margin: 0 auto;
        animation: fadeIn 1s ease-in-out 0.6s both;
    }
    
    @keyframes fadeInDown {
        from {
            opacity: 0;
            transform: translateY(-30px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    
    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(30px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    
    @keyframes fadeIn {
        from {
            opacity: 0;
        }
        to {
            opacity: 1;
        }
    }
</style>