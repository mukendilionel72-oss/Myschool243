<!-- Bannière avec effet machine à écrire -->
<section class="banner-area relative" id="home">
    <div class="overlay overlay-bg"></div>
    <div class="container">
        <div class="row fullscreen d-flex align-items-center justify-content-between">
            <div class="banner-content col-lg-9 col-md-12">
                @auth
                    @php
                        $user = Auth::user();
                        $roleCode = $user->role->code_role ?? '';
                        $userName = $user->username ?? ($user->personne->nom_complet ?? 'Utilisateur');
                        $prenom = explode(' ', $userName)[0];
                        
                        // Récupérer le nom de la plateforme
                        $plateforme = \App\Models\Plateforme::first();
                        $plateformeNom = $plateforme ? $plateforme->nom : 'SchoolApp RDC';
                        
                        // Récupérer le nom de l'établissement selon le rôle
                        $etablissementNom = 'votre établissement';
                        if ($user->personne && $user->personne->etablissement_id) {
                            $etab = \App\Models\Etablissement::find($user->personne->etablissement_id);
                            $etablissementNom = $etab ? $etab->nom : 'votre établissement';
                        } elseif ($user->enseignant && $user->enseignant->etablissement_id) {
                            $etab = \App\Models\Etablissement::find($user->enseignant->etablissement_id);
                            $etablissementNom = $etab ? $etab->nom : 'votre établissement';
                        } elseif ($user->eleve && $user->eleve->inscription) {
                            $etab = \App\Models\Etablissement::find($user->eleve->inscription->etablissement_id);
                            $etablissementNom = $etab ? $etab->nom : 'votre établissement';
                        } elseif ($user->parent && $user->parent->inscription) {
                            $etab = \App\Models\Etablissement::find($user->parent->inscription->etablissement_id);
                            $etablissementNom = $etab ? $etab->nom : 'votre établissement';
                        }
                        
                        // Déterminer les messages selon le rôle
                        if ($roleCode === 'SUPER_ADMIN') {
                            $staticText = "Bienvenue Super Administrateur,";
                            $dynamicTexts = [$plateformeNom, 'Plateforme de Gestion Scolaire', 'Votre Espace d\'Administration'];
                            $descriptions = [
                                'Gérez l\'ensemble de la plateforme depuis votre tableau de bord.',
                                'Supervisez tous les établissements et utilisateurs.',
                                'Accédez aux statistiques globales et rapports financiers.'
                            ];
                        } 
                        elseif ($roleCode === 'ADMIN_ECOLE' || $roleCode === 'DIRECTION') {
                            $staticText = "Bienvenue $prenom,";
                            $dynamicTexts = [$etablissementNom, 'Gestion Administrative', 'Tableau de Bord Direction'];
                            $descriptions = [
                                'Gérez votre établissement scolaire en toute simplicité.',
                                'Suivez les inscriptions, les notes et les paiements.',
                                'Communiquez avec les parents et les enseignants.'
                            ];
                        }
                        elseif ($roleCode === 'ENSEIGNANT') {
                            $staticText = "Bienvenue Professeur $prenom,";
                            $dynamicTexts = [$etablissementNom, 'Votre Espace Enseignant', 'Gestion de Classes'];
                            $descriptions = [
                                'Gérez vos classes et vos élèves.',
                                'Saisissez les notes et les appréciations.',
                                'Suivez l\'assiduité de vos élèves.'
                            ];
                        }
                        elseif ($roleCode === 'ELEVE') {
                            $staticText = "Bienvenue $prenom,";
                            $dynamicTexts = [$etablissementNom, 'Votre Espace Élève', 'Suivi Scolaire'];
                            $descriptions = [
                                'Consultez vos notes et vos bulletins.',
                                'Suivez votre progression scolaire.',
                                'Accédez à votre emploi du temps.'
                            ];
                        }
                        elseif ($roleCode === 'PARENT') {
                            $staticText = "Bienvenue $prenom,";
                            $dynamicTexts = [$etablissementNom, 'Votre Espace Parent', 'Suivi des Enfants'];
                            $descriptions = [
                                'Suivez la scolarité de vos enfants.',
                                'Consultez les notes et les absences.',
                                'Recevez les communications de l\'école.'
                            ];
                        }
                        else {
                            $staticText = "Bienvenue $prenom,";
                            $dynamicTexts = [$etablissementNom, 'Votre Espace', 'Accès aux Services'];
                            $descriptions = [
                                'Accédez à vos informations personnelles.',
                                'Consultez vos données et suivez votre activité.',
                                'Restez connecté avec votre établissement.'
                            ];
                        }
                    @endphp
                    
                    <h1 class="text-uppercase">
                        <span class="static-text">{{ $staticText }} </span>
                        <span class="typing-text" id="typing-text"></span>
                    </h1>
                    <p class="pt-10 pb-10">
                        <span class="typing-description" id="typing-description"></span>
                    </p>
                @else
                    @php
                        $plateforme = \App\Models\Plateforme::first();
                        $plateformeNom = $plateforme ? $plateforme->nom : 'SchoolApp RDC';
                        
                        $staticText = "Bienvenue à";
                        $dynamicTexts = [$plateformeNom, 'Votre Plateforme Éducative', 'Gestion Scolaire Simplifiée'];
                        $descriptions = [
                            'Une plateforme complète pour la gestion de votre établissement scolaire.',
                            'Inscriptions, notes, paiements, tout en un seul endroit.',
                            'Rejoignez dès maintenant la révolution numérique de l\'éducation.'
                        ];
                    @endphp
                    
                    <h1 class="text-uppercase">
                        <span class="static-text">{{ $staticText }} </span>
                        <span class="typing-text" id="typing-text"></span>
                    </h1>
                    <p class="pt-10 pb-10">
                        <span class="typing-description" id="typing-description"></span>
                    </p>
                @endauth
            </div>
        </div>
    </div>
</section>

<style>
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
</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        @auth
            @php
                $titleTexts = json_encode($dynamicTexts);
                $descTexts = json_encode($descriptions);
            @endphp
            const titleTexts = @json($dynamicTexts);
            const descTexts = @json($descriptions);
        @else
            @php
                $plateforme = \App\Models\Plateforme::first();
                $plateformeNom = $plateforme ? $plateforme->nom : 'SchoolApp RDC';
                $titleTexts = [$plateformeNom, 'Votre Plateforme Éducative', 'Gestion Scolaire Simplifiée'];
                $descTexts = [
                    'Une plateforme complète pour la gestion de votre établissement scolaire.',
                    'Inscriptions, notes, paiements, tout en un seul endroit.',
                    'Rejoignez dès maintenant la révolution numérique de l\'éducation.'
                ];
            @endphp
            const titleTexts = @json($titleTexts);
            const descTexts = @json($descTexts);
        @endauth
        
        const titleElement = document.getElementById('typing-text');
        const descElement = document.getElementById('typing-description');
        
        let textIndex = 0;
        let charIndex = 0;
        let isDeleting = false;
        let isPaused = false;
        
        function typeEffect() {
            const currentTitle = titleTexts[textIndex];
            const currentDesc = descTexts[textIndex];
            
            if (!isDeleting && !isPaused) {
                if (charIndex <= currentTitle.length) {
                    titleElement.textContent = currentTitle.substring(0, charIndex);
                }
                if (charIndex <= currentDesc.length) {
                    descElement.textContent = currentDesc.substring(0, charIndex);
                }
                charIndex++;
                
                if (charIndex > currentTitle.length && charIndex > currentDesc.length) {
                    isPaused = true;
                    setTimeout(() => {
                        isDeleting = true;
                        isPaused = false;
                    }, 3000);
                }
                
                setTimeout(typeEffect, 80);
            }
            else if (isDeleting && !isPaused) {
                if (charIndex > 0) {
                    charIndex--;
                    titleElement.textContent = currentTitle.substring(0, charIndex);
                    descElement.textContent = currentDesc.substring(0, charIndex);
                }
                
                if (charIndex === 0) {
                    isPaused = true;
                    setTimeout(() => {
                        isDeleting = false;
                        isPaused = false;
                        textIndex = (textIndex + 1) % titleTexts.length;
                    }, 800);
                }
                
                setTimeout(typeEffect, 50);
            }
            else {
                setTimeout(typeEffect, 100);
            }
        }
        
        setTimeout(typeEffect, 500);
    });
</script>