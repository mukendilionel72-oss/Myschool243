<?php
// app/Services/Aide/ParentAgentIAService.php

namespace App\Services\Aide;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use App\Models\Plateforme;
use Carbon\Carbon;

class ParentAgentIAService
{
    protected $user = null;
    protected $apiKey;  // ← MODIFIÉ : plus d'initialisation avec env()
    protected $model = 'llama-3.1-8b-instant';
    protected $plateformeNom = null;
    protected $etablissement = null;
    protected $nomEtablissement = null;
    
    // ✅ FUSEAU HORAIRE RDC (UTC+2)
    protected $timezone = 'Africa/Kinshasa';
    
    // ✅ GESTION DE L'HISTORIQUE DES SALUTATIONS
    protected $aDejaSaluer = false;
    
    // ✅ SALUTATIONS PAR MOMENT DE LA JOURNÉE
    protected $salutations = [
        'matin' => ['debut' => 5, 'fin' => 12, 'message' => 'Bonjour', 'emoji' => '☀️'],
        'apres_midi' => ['debut' => 12, 'fin' => 18, 'message' => 'Bon après-midi', 'emoji' => '🌤️'],
        'soir' => ['debut' => 18, 'fin' => 22, 'message' => 'Bonsoir', 'emoji' => '🌙'],
        'nuit' => ['debut' => 22, 'fin' => 5, 'message' => 'Bonsoir', 'emoji' => '🌙']
    ];
    
    // ✅ MODULES PARENT (centrés sur les besoins du parent)
    protected $modulesParent = [
        'enfants' => [
            'name' => 'Mes enfants',
            'description' => 'Consulter la liste de vos enfants, leurs informations, leur classe',
            'sous_modules' => ['liste_enfants', 'details_enfant', 'classe_enfant']
        ],
        'notes' => [
            'name' => 'Notes',
            'description' => 'Consulter les notes de vos enfants par matière, période, trimestre',
            'sous_modules' => ['notes_par_matiere', 'notes_par_periode', 'moyenne_enfant']
        ],
        'bulletins' => [
            'name' => 'Bulletins',
            'description' => 'Télécharger et consulter les bulletins scolaires de vos enfants',
            'sous_modules' => ['consulter_bulletin', 'telecharger_pdf', 'releve_notes']
        ],
        'absences' => [
            'name' => 'Absences',
            'description' => 'Suivre les absences de vos enfants et les justifier',
            'sous_modules' => ['liste_absences', 'justifier_absence', 'suivi_justification']
        ],
        'paiements' => [
            'name' => 'Paiements',
            'description' => 'Consulter l\'historique des paiements, les restes à payer',
            'sous_modules' => ['historique_paiements', 'reste_a_payer', 'telecharger_recu']
        ],
        'emploi_temps' => [
            'name' => 'Emploi du temps',
            'description' => 'Consulter l\'emploi du temps de vos enfants',
            'sous_modules' => ['horaire_hebdomadaire', 'cours_par_jour']
        ],
        'communication' => [
            'name' => 'Communication',
            'description' => 'Envoyer des messages à l\'école, consulter les annonces',
            'sous_modules' => ['envoyer_message', 'annonces_ecole', 'notifications']
        ],
        'messagerie' => [
            'name' => 'Messagerie',
            'description' => 'Envoyer et recevoir des messages avec la direction de l\'école',
            'sous_modules' => ['envoyer_message', 'repondre_message', 'consulter_conversations', 'pieces_jointes', 'audio_vocal']
        ],
        'profil' => [
            'name' => 'Mon profil',
            'description' => 'Gérer vos informations personnelles, mot de passe',
            'sous_modules' => ['modifier_profil', 'changer_mot_de_passe', 'photo_profil']
        ]
    ];
    
    // ✅ MENTIONS EPST (Système éducatif congolais)
    protected $mentionsEPST = [
        'Elite' => '≥ 85%',
        'Très Grande Distinction' => '80% - 84.99%',
        'Grande Distinction' => '75% - 79.99%',
        'Distinction' => '70% - 74.99%',
        'Satisfaction' => '60% - 69.99%',
        'Passable' => '50% - 59.99%',
        'Echec' => '< 50%'
    ];
    
    // ✅ MOTIFS RDC POUR JUSTIFICATION
    protected $motifsRDC = [
        'maladie' => 'Avec certificat médical',
        'deuil' => 'Décès dans la famille',
        'force_majeure' => 'Cas exceptionnels',
        'pluie' => 'Intempéries (spécifique RDC)',
        'autre' => 'Autre motif justifié'
    ];
    
    // ✅ STATUTS DES MESSAGES
    protected $statutsMessages = [
        'nouveau' => 'Message envoyé, en attente de lecture par la direction',
        'en_cours' => 'Message lu par la direction, réponse en cours',
        'traite' => 'Message traité, réponse envoyée',
        'ferme' => 'Conversation terminée'
    ];
    
    // ✅ PRIORITÉS DES MESSAGES
    protected $prioritesMessages = [
        'basse' => 'Basse priorité',
        'normale' => 'Priorité normale',
        'haute' => 'Haute priorité',
        'urgente' => 'Urgent - À traiter immédiatement'
    ];
    
    public function __construct()
    {
        // ← AJOUTÉ : initialisation de l'API key dans le constructeur
        $this->apiKey = env('GROQ_API_KEY');
        
        $this->plateformeNom = $this->getPlateformeNom();
        date_default_timezone_set($this->timezone);
        Carbon::setLocale('fr');
    }
    
    public function setUser($user)
    {
        $this->user = $user;
        
        // ✅ Récupérer l'établissement et son nom
        if ($user && $user->personne && $user->personne->etablissement_id) {
            $this->etablissement = DB::table('etablissements')->find($user->personne->etablissement_id);
            if ($this->etablissement) {
                $this->nomEtablissement = $this->etablissement->nom ?? 'votre école';
            }
        }
        
        return $this;
    }
    
    public function resetSalutation()
    {
        $this->aDejaSaluer = false;
        return $this;
    }
    
    private function getPlateformeNom(): string
    {
        try {
            $plateforme = Plateforme::first();
            if ($plateforme && $plateforme->nom) {
                return $plateforme->nom;
            }
        } catch (\Exception $e) {
            Log::warning('Impossible de récupérer le nom de la plateforme: ' . $e->getMessage());
        }
        return 'SchoolApp RDC';
    }
    
    private function getCurrentTime(): Carbon
    {
        return Carbon::now($this->timezone);
    }
    
    private function getSalutation(): string
    {
        $heure = (int)$this->getCurrentTime()->format('H');
        
        foreach ($this->salutations as $periode => $data) {
            if ($periode === 'nuit') {
                if ($heure >= $data['debut'] || $heure < $data['fin']) {
                    return "{$data['emoji']} {$data['message']}";
                }
            } else {
                if ($heure >= $data['debut'] && $heure < $data['fin']) {
                    return "{$data['emoji']} {$data['message']}";
                }
            }
        }
        
        return "👋 Bonjour";
    }
    
    private function getWelcomeMessage(string $nom): string
    {
        $now = $this->getCurrentTime();
        $heure = $now->format('H');
        $minute = $now->format('i');
        $salutation = $this->getSalutation();
        
        $ecoleNom = $this->nomEtablissement ?? 'votre école';
        
        if ($heure < 12) {
            return "{$salutation} {$nom} ! Bienvenue sur l'espace parent de **{$ecoleNom}**. Il est {$heure}h{$minute}. Je suis là pour vous aider à suivre la scolarité de vos enfants !";
        } elseif ($heure < 18) {
            return "{$salutation} {$nom} ! Il est {$heure}h{$minute}. Comment puis-je vous aider à suivre vos enfants à **{$ecoleNom}** ?";
        } else {
            return "{$salutation} {$nom} ! Il est {$heure}h{$minute}. Je suis là pour répondre à vos questions sur la scolarité de vos enfants à **{$ecoleNom}**.";
        }
    }
    
    private function isGreeting(string $question): bool
    {
        $q = strtolower(trim($question));
        $greetings = ['bonjour', 'salut', 'coucou', 'hello', 'hi', 'mbote', 'sango', 'bonsoir', 'bjr'];
        
        foreach ($greetings as $greeting) {
            if (str_contains($q, $greeting)) {
                return true;
            }
        }
        return false;
    }
    
    public function answer(string $question): array
    {
        try {
            $isGreeting = $this->isGreeting($question);
            
            if ($isGreeting && $this->aDejaSaluer) {
                return $this->responseWithoutGreeting($question);
            }
            
            if ($isGreeting && !$this->aDejaSaluer) {
                $this->aDejaSaluer = true;
                return $this->greetingResponse($question);
            }
            
            return $this->normalResponse($question);
            
        } catch (\Exception $e) {
            Log::error('ParentAgentIA exception: ' . $e->getMessage());
            return $this->fallbackResponse($question);
        }
    }
    
    private function greetingResponse(string $question): array
    {
        $nom = $this->getUserFirstName();
        $welcomeMessage = $this->getWelcomeMessage($nom);
        
        $this->saveInteraction($question, $welcomeMessage);
        
        return [
            'reponse' => $welcomeMessage,
            'connaissances' => [],
            'module' => 'greeting',
            'confidence' => 0.95,
            'heure' => $this->getCurrentTime()->format('H:i')
        ];
    }
    
    private function responseWithoutGreeting(string $question): array
    {
        $prompt = $this->buildPromptWithoutGreeting($question);
        
        $response = Http::withHeaders([
            'Authorization' => 'Bearer ' . $this->apiKey,
            'Content-Type' => 'application/json',
        ])->withOptions([
            'verify' => false,
        ])->timeout(30)->post('https://api.groq.com/openai/v1/chat/completions', [
            'model' => $this->model,
            'messages' => [
                ['role' => 'system', 'content' => $this->getSystemPromptWithoutGreeting()],
                ['role' => 'user', 'content' => $prompt]
            ],
            'temperature' => 0.8,
            'max_tokens' => 500
        ]);
        
        if ($response->successful()) {
            $data = $response->json();
            $reponse = $data['choices'][0]['message']['content'];
            
            $this->saveInteraction($question, $reponse);
            
            return [
                'reponse' => $reponse,
                'connaissances' => [],
                'module' => 'groq',
                'confidence' => 0.95,
                'heure' => $this->getCurrentTime()->format('H:i')
            ];
        }
        
        return $this->fallbackResponseWithoutGreeting($question);
    }
    
    private function normalResponse(string $question): array
    {
        $prompt = $this->buildPromptWithoutGreeting($question);
        
        $response = Http::withHeaders([
            'Authorization' => 'Bearer ' . $this->apiKey,
            'Content-Type' => 'application/json',
        ])->withOptions([
            'verify' => false,
        ])->timeout(30)->post('https://api.groq.com/openai/v1/chat/completions', [
            'model' => $this->model,
            'messages' => [
                ['role' => 'system', 'content' => $this->getSystemPromptWithoutGreeting()],
                ['role' => 'user', 'content' => $prompt]
            ],
            'temperature' => 0.8,
            'max_tokens' => 500
        ]);
        
        if ($response->successful()) {
            $data = $response->json();
            $reponse = $data['choices'][0]['message']['content'];
            
            $this->saveInteraction($question, $reponse);
            
            return [
                'reponse' => $reponse,
                'connaissances' => [],
                'module' => 'groq',
                'confidence' => 0.95,
                'heure' => $this->getCurrentTime()->format('H:i')
            ];
        }
        
        return $this->fallbackResponseWithoutGreeting($question);
    }
    
    private function getSystemPromptWithoutGreeting(): string
    {
        $ecoleNom = $this->nomEtablissement ?? 'votre école';
        $modulesList = $this->getModulesListForPrompt();
        $mentionsList = $this->getMentionsListForPrompt();
        $motifsList = $this->getMotifsListForPrompt();
        $statutsList = $this->getStatutsMessagesForPrompt();
        $prioritesList = $this->getPrioritesMessagesForPrompt();
        $heureActuelle = $this->getCurrentTime()->format('H:i');
        
        return "Tu es un assistant expert pour les parents de **{$ecoleNom}**, un établissement scolaire en RDC.
Il est actuellement {$heureActuelle} (heure de Kinshasa, UTC+2).

**RÈGLE IMPORTANTE :**
- NE PAS répéter de salutation (Bonjour, Bonsoir, etc.) car l'utilisateur a déjà salué
- Sois direct et va droit au but
- Reste chaleureux mais sans formule de salutation
- Réponds toujours en utilisant le nom de l'établissement : {$ecoleNom}

**FONCTIONNALITÉS DISPONIBLES POUR LES PARENTS :**
$modulesList

**MESSAGERIE PARENT-DIRECTION :**
- Vous pouvez envoyer des messages à la direction via 'Messages' → 'Nouveau message'
- Vous pouvez joindre des fichiers : images, PDF, DOC, MP3 (audio), MP4 (vidéo)
- Vous pouvez enregistrer des messages vocaux directement (microphone)
- Statuts des messages :
$statutsList

- Priorités des messages :
$prioritesList

**MENTIONS EPST (Bulletins) :**
$mentionsList

**MOTIFS D'ABSENCE/RETARD (RDC) :**
$motifsList

**Règles :**
- Pour les questions sur la messagerie, explique comment envoyer des messages, joindre des fichiers, enregistrer des audios
- Pour les questions techniques, donne des explications claires et structurées
- Adapte tes réponses au rôle de parent
- Si tu ne sais pas, propose d'ouvrir un ticket support
- Parle comme un conseiller scolaire compétent mais sans répéter les salutations";
    }
    
    private function buildPromptWithoutGreeting(string $question): string
    {
        $nom = $this->getUserFirstName();
        $role = 'parent d\'élève';
        $ecoleNom = $this->nomEtablissement ?? 'votre école';
        
        return "Utilisateur: $nom, rôle: $role\nÉtablissement: $ecoleNom\n\nQuestion: $question\n\nRéponds de manière naturelle, chaleureuse mais sans répéter de salutation (pas de Bonjour/Bonsoir):";
    }
    
    private function getModulesListForPrompt(): string
    {
        $list = [];
        foreach ($this->modulesParent as $key => $module) {
            $list[] = "- **{$module['name']}** : {$module['description']}";
        }
        return implode("\n", $list);
    }
    
    private function getStatutsMessagesForPrompt(): string
    {
        $list = [];
        foreach ($this->statutsMessages as $statut => $description) {
            $list[] = "- {$statut} : {$description}";
        }
        return implode("\n", $list);
    }
    
    private function getPrioritesMessagesForPrompt(): string
    {
        $list = [];
        foreach ($this->prioritesMessages as $priorite => $description) {
            $list[] = "- {$priorite} : {$description}";
        }
        return implode("\n", $list);
    }
    
    private function getMentionsListForPrompt(): string
    {
        $list = [];
        foreach ($this->mentionsEPST as $mention => $seuil) {
            $list[] = "- {$mention} : {$seuil}";
        }
        return implode("\n", $list);
    }
    
    private function getMotifsListForPrompt(): string
    {
        $list = [];
        foreach ($this->motifsRDC as $motif => $description) {
            $list[] = "- {$motif} : {$description}";
        }
        return implode("\n", $list);
    }
    
    private function getUserFirstName(): string
    {
        if ($this->user && $this->user->personne && $this->user->personne->nom_complet) {
            $parts = explode(' ', $this->user->personne->nom_complet);
            return $parts[0];
        }
        return 'cher parent';
    }
    
    private function getUserRole(): string
    {
        return 'parent d\'élève';
    }
    
    private function saveInteraction(string $question, string $reponse): void
    {
        try {
            DB::table('aide_interactions')->insert([
                'utilisateur_id' => $this->user?->id,
                'question' => $question,
                'reponse' => $reponse,
                'module' => $this->detectModule($question),
                'provider' => 'groq',
                'created_at' => now()
            ]);
        } catch (\Exception $e) {
            // Ignorer
        }
    }
    
    private function detectModule(string $question): string
    {
        $q = strtolower($question);
        
        $keywords = [
            'enfants' => ['enfant', 'enfants', 'mon enfant', 'mes enfants', 'élève'],
            'notes' => ['note', 'notes', 'moyenne', 'résultat', 'coefficient'],
            'bulletins' => ['bulletin', 'bulletins', 'relevé', 'mention'],
            'absences' => ['absence', 'absences', 'justifier', 'justificatif', 'motif'],
            'paiements' => ['paiement', 'paiements', 'frais', 'facture', 'reçu', 'recu'],
            'emploi_temps' => ['emploi', 'horaire', 'cours', 'emploi du temps'],
            'communication' => ['message', 'messages', 'annonce', 'notification', 'contacter'],
            'messagerie' => ['message', 'messages', 'envoyer', 'répondre', 'audio', 'vocal', 'pièce jointe', 'piece jointe', 'fichier', 'enregistrement', 'micro'],
            'profil' => ['profil', 'mot de passe', 'photo', 'compte']
        ];
        
        foreach ($keywords as $module => $words) {
            foreach ($words as $word) {
                if (str_contains($q, $word)) {
                    return $module;
                }
            }
        }
        
        return 'general';
    }
    
    private function fallbackResponseWithoutGreeting(string $question): array
    {
        $q = strtolower($question);
        $nom = $this->getUserFirstName();
        $ecoleNom = $this->nomEtablissement ?? 'votre école';
        
        if (str_contains($q, 'message') || str_contains($q, 'envoyer') || str_contains($q, 'répondre')) {
            return ['reponse' => $this->getMessagingGuide(), 'module' => 'fallback', 'confidence' => 0.6];
        }
        
        if (str_contains($q, 'audio') || str_contains($q, 'vocal') || str_contains($q, 'enregistrement')) {
            return ['reponse' => $this->getAudioGuide(), 'module' => 'fallback', 'confidence' => 0.6];
        }
        
        if (str_contains($q, 'piece') || str_contains($q, 'fichier') || str_contains($q, 'joindre')) {
            return ['reponse' => $this->getAttachmentsGuide(), 'module' => 'fallback', 'confidence' => 0.6];
        }
        
        if (str_contains($q, 'statut') || str_contains($q, 'nouveau') || str_contains($q, 'en cours')) {
            return ['reponse' => $this->getStatusGuide(), 'module' => 'fallback', 'confidence' => 0.6];
        }
        
        if (str_contains($q, 'enfant') || str_contains($q, 'mes enfants')) {
            return ['reponse' => "👨‍👩‍👧‍👦 Pour voir la liste de vos enfants, allez dans le menu 'Mes enfants'. Vous y trouverez toutes les informations sur leur scolarité à **{$ecoleNom}**.", 'module' => 'fallback', 'confidence' => 0.6];
        }
        
        if (str_contains($q, 'note')) {
            return ['reponse' => "📝 Pour consulter les notes de votre enfant :\n1. Allez dans 'Suivi scolaire' → 'Notes'\n2. Sélectionnez votre enfant\n3. Vous verrez toutes ses notes par matière et période\n4. La moyenne générale est calculée automatiquement", 'module' => 'fallback', 'confidence' => 0.6];
        }
        
        if (str_contains($q, 'bulletin')) {
            return ['reponse' => "📄 **Bulletins scolaires** :\n- Allez dans 'Suivi scolaire' → 'Bulletins'\n- Choisissez votre enfant\n- Téléchargez ses bulletins au format PDF\n- Les mentions EPST sont : Élite, Très Grande Distinction, Grande Distinction, Distinction, Satisfaction, Passable, Échec", 'module' => 'fallback', 'confidence' => 0.6];
        }
        
        if (str_contains($q, 'absence') || str_contains($q, 'justifier')) {
            return ['reponse' => "📅 **Gestion des absences** :\n1. Allez dans 'Suivi scolaire' → 'Absences'\n2. Sélectionnez votre enfant\n3. Pour justifier une absence, cliquez sur le bouton 'Justifier'\n4. Choisissez le motif (maladie, deuil, force majeure, pluie)\n5. Ajoutez un document justificatif si nécessaire\n6. Votre demande sera traitée par l'administration de **{$ecoleNom}**", 'module' => 'fallback', 'confidence' => 0.6];
        }
        
        if (str_contains($q, 'paiement') || str_contains($q, 'frais')) {
            return ['reponse' => "💰 **Paiements** :\n- Consultez l'historique des paiements\n- Visualisez les restes à payer\n- Téléchargez vos reçus au format PDF\n- Suivez les échéances à venir", 'module' => 'fallback', 'confidence' => 0.6];
        }
        
        if (str_contains($q, 'emploi') || str_contains($q, 'horaire')) {
            return ['reponse' => "⏰ **Emploi du temps** :\n1. Allez dans 'Suivi scolaire' → 'Emploi du temps'\n2. Sélectionnez votre enfant\n3. Visualisez l'horaire hebdomadaire\n4. Vous pouvez aussi télécharger le PDF", 'module' => 'fallback', 'confidence' => 0.6];
        }
        
        if (str_contains($q, 'profil') || str_contains($q, 'mot de passe')) {
            return ['reponse' => "👤 **Mon profil** :\n- Modifiez vos informations personnelles\n- Changez votre mot de passe\n- Ajoutez ou modifiez votre photo de profil", 'module' => 'fallback', 'confidence' => 0.6];
        }
        
        if (str_contains($q, 'classe')) {
            return ['reponse' => "🏫 **Classe de votre enfant** :\nLes classes sont organisées par niveaux :\n- Maternelle (M1, M2, M3)\n- Primaire (1P à 6P)\n- Secondaire (1H à 6H) avec sections et options", 'module' => 'fallback', 'confidence' => 0.6];
        }
        
        return ['reponse' => $this->getFullGuide(), 'module' => 'fallback', 'confidence' => 0.3];
    }
    
    private function getMessagingGuide(): string
    {
        return "💬 **Messagerie Parent-Direction** :\n\n" .
               "📨 **Envoyer un message** :\n" .
               "1. Allez dans 'Messages' → 'Nouveau message'\n" .
               "2. Choisissez la direction destinataire\n" .
               "3. Saisissez l'objet et votre message\n" .
               "4. Vous pouvez joindre des fichiers (images, PDF, audio, vidéo)\n" .
               "5. Cliquez sur 'Envoyer'\n\n" .
               "🎤 **Message vocal** :\n" .
               "1. Dans le formulaire, cliquez sur 'Enregistrer'\n" .
               "2. Autorisez l'accès au microphone\n" .
               "3. Enregistrez votre message (max 2 minutes)\n" .
               "4. Écoutez l'aperçu avant d'envoyer\n\n" .
               "📎 **Pièces jointes acceptées** :\n" .
               "- Images : JPG, PNG, GIF\n" .
               "- Documents : PDF, DOC, DOCX\n" .
               "- Audio : MP3, WAV, OGG\n" .
               "- Vidéo : MP4\n" .
               "- Taille max : 20MB par fichier\n\n" .
               "📊 **Statuts des messages** :\n" .
               "- 🟡 Nouveau : En attente de lecture\n" .
               "- 🔵 En cours : Lu, réponse en préparation\n" .
               "- 🟢 Traité : Réponse envoyée\n" .
               "- ⚪ Fermé : Conversation terminée\n\n" .
               "🔔 **Notifications** : Vous recevez une notification quand la direction répond à votre message.";
    }
    
    private function getAudioGuide(): string
    {
        return "🎤 **Enregistrement audio** :\n\n" .
               "1. Dans la zone de réponse, cliquez sur le bouton **'Enregistrer'**\n" .
               "2. Autorisez l'accès au microphone (première fois uniquement)\n" .
               "3. Parlez clairement dans votre micro\n" .
               "4. Cliquez sur **'Arrêter'** quand vous avez terminé\n" .
               "5. Écoutez l'aperçu pour vérifier votre message\n" .
               "6. Cliquez sur **'Envoyer audio'** pour l'envoyer\n\n" .
               "📏 **Limites** :\n" .
               "- Durée maximale : 2 minutes\n" .
               "- Taille maximale : 20MB\n" .
               "- Formats acceptés : MP3, WAV, OGG\n\n" .
               "💡 **Astuce** : Parlez distinctement et évitez les bruits de fond pour une meilleure qualité.";
    }
    
    private function getAttachmentsGuide(): string
    {
        return "📎 **Pièces jointes** :\n\n" .
               "**Formats acceptés** :\n" .
               "- 📷 Images : JPG, JPEG, PNG, GIF\n" .
               "- 📄 Documents : PDF, DOC, DOCX\n" .
               "- 🎵 Audio : MP3, WAV, OGG\n" .
               "- 🎬 Vidéo : MP4\n\n" .
               "**Limites** :\n" .
               "- Taille max par fichier : 20MB\n" .
               "- Nombre de fichiers : illimité\n\n" .
               "**Comment joindre** :\n" .
               "1. Cliquez sur 'Choisir un fichier'\n" .
               "2. Sélectionnez le(s) fichier(s) sur votre ordinateur\n" .
               "3. Vous pouvez aussi glisser-déposer les fichiers dans la zone\n" .
               "4. Les fichiers s'afficheront avec un aperçu\n" .
               "5. Cliquez sur la croix pour supprimer un fichier\n\n" .
               "**Visualisation** :\n" .
               "- Les images s'affichent en aperçu\n" .
               "- Les audios ont un lecteur intégré\n" .
               "- Les PDF s'ouvrent dans un nouvel onglet";
    }
    
    private function getStatusGuide(): string
    {
        return "📊 **Statuts des messages** :\n\n" .
               "| Statut | Signification |\n" .
               "|--------|---------------|\n" .
               "| 🟡 **Nouveau** | Votre message vient d'être envoyé. La direction ne l'a pas encore lu. |\n" .
               "| 🔵 **En cours** | La direction a lu votre message et prépare une réponse. |\n" .
               "| 🟢 **Traité** | La direction a répondu à votre message. |\n" .
               "| ⚪ **Fermé** | La conversation est terminée. |\n\n" .
               "💡 **Note** : Vous recevrez une notification quand le statut de votre message change.";
    }
    
    private function getFullGuide(): string
    {
        return "🤔 Je suis là pour vous aider à suivre la scolarité de vos enfants à **{$this->nomEtablissement}**. Je peux vous renseigner sur :\n\n" .
               "👨‍👩‍👧‍👦 **Mes enfants** : Consulter la liste et les infos de vos enfants\n" .
               "📝 **Notes** : Voir les notes, moyennes, résultats\n" .
               "📄 **Bulletins** : Télécharger les bulletins PDF\n" .
               "📅 **Absences** : Suivre et justifier les absences\n" .
               "💰 **Paiements** : Historique, restes à payer, reçus\n" .
               "⏰ **Emploi du temps** : Horaire hebdomadaire\n" .
               "💬 **Messagerie** : Envoyer des messages à la direction\n" .
               "   - Messages texte avec pièces jointes\n" .
               "   - Messages vocaux (microphone)\n" .
               "   - Suivi des statuts (Nouveau, En cours, Traité)\n" .
               "👤 **Mon profil** : Gérer vos informations personnelles\n\n" .
               "Que voulez-vous savoir ? Posez-moi votre question !";
    }
    
    private function fallbackResponse(string $question): array
    {
        $q = strtolower($question);
        $nom = $this->getUserFirstName();
        $ecoleNom = $this->nomEtablissement ?? 'votre école';
        $heure = $this->getCurrentTime()->format('H:i');
        $salutation = $this->getSalutation();
        
        if ($this->isGreeting($question) && !$this->aDejaSaluer) {
            $this->aDejaSaluer = true;
            return ['reponse' => $this->getWelcomeMessage($nom), 'module' => 'fallback', 'confidence' => 0.6];
        }
        
        if ($this->isGreeting($question) && $this->aDejaSaluer) {
            return ['reponse' => "Je suis là ! Comment puis-je vous aider à suivre vos enfants à **{$ecoleNom}** ?", 'module' => 'fallback', 'confidence' => 0.6];
        }
        
        if (str_contains($q, 'heure') || str_contains($q, 'temps')) {
            return ['reponse' => "🕐 Il est actuellement {$heure} à Kinshasa.", 'module' => 'fallback', 'confidence' => 0.6];
        }
        
        if (str_contains($q, 'ça va') || str_contains($q, 'et toi')) {
            return ['reponse' => "😊 Je vais bien, merci ! De quoi avez-vous besoin pour suivre vos enfants à **{$ecoleNom}** ?", 'module' => 'fallback', 'confidence' => 0.5];
        }
        
        if (str_contains($q, 'pluie')) {
            return ['reponse' => "☔ Sur **{$ecoleNom}**, vous pouvez enregistrer 'pluie' comme motif d'absence/retard. C'est spécifique à la RDC !", 'module' => 'fallback', 'confidence' => 0.6];
        }
        
        return ['reponse' => $this->getFullGuide(), 'module' => 'fallback', 'confidence' => 0.3];
    }
}