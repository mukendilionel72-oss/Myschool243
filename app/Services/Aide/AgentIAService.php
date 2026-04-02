<?php
// app/Services/Aide/AgentIAService.php

namespace App\Services\Aide;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use App\Models\Plateforme;
use Carbon\Carbon;

class AgentIAService
{
    protected $user = null;
    protected $apiKey;  // ← MODIFIÉ : plus d'initialisation avec env()
    protected $model = 'llama-3.1-8b-instant';
    protected $plateformeNom = null;
    protected $etablissementNom = null;
    protected $niveauScolaire = null;
    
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
    
    // ✅ EXPRESSIONS LOCALES RDC
    protected $expressions = [
        'na ngaï' => 'c\'est moi',
        'sango' => 'bonjour',
        'merci mingi' => 'merci beaucoup',
        'mbote' => 'bonjour',
        'kelasi' => 'école/études'
    ];
    
    // ✅ LISTE COMPLETE DES MODULES ET SOUS-MODULES
    protected $modules = [
        'etablissement' => [
            'name' => 'Établissement',
            'description' => 'Gestion des écoles, profils, logos, informations',
            'sous_modules' => ['informations', 'logo', 'coordonnees', 'type_etablissement']
        ],
        'annee_scolaire' => [
            'name' => 'Année scolaire',
            'description' => 'Gestion des années scolaires, dates de début/fin, statut',
            'sous_modules' => ['creation', 'planification', 'cloture']
        ],
        'periodes' => [
            'name' => 'Périodes scolaires',
            'description' => 'P1, P2, P3, P4, P5, P6, examens',
            'sous_modules' => ['trimestres', 'semestres', 'periodes_evaluation']
        ],
        'inscription' => [
            'name' => 'Inscriptions',
            'description' => 'Inscription des nouveaux élèves',
            'sous_modules' => ['nouvelle_inscription', 'reinscription', 'transfert', 'test_admission']
        ],
        'eleves' => [
            'name' => 'Élèves',
            'description' => 'Gestion des élèves, dossiers, suivi',
            'sous_modules' => ['fiche_eleve', 'historique', 'changement_classe', 'transfert']
        ],
        'parents' => [
            'name' => 'Parents',
            'description' => 'Gestion des parents et tuteurs',
            'sous_modules' => ['contact', 'lien_parental', 'responsable_legal']
        ],
        'enseignants' => [
            'name' => 'Enseignants',
            'description' => 'Gestion des enseignants, contrats, salaires',
            'sous_modules' => ['contrat', 'salaire', 'affectation', 'absence']
        ],
        'classes' => [
            'name' => 'Classes',
            'description' => 'Gestion des classes, effectifs, titulaires',
            'sous_modules' => ['creation_classe', 'repartition', 'transfert_classe']
        ],
        'niveaux' => [
            'name' => 'Niveaux scolaires',
            'description' => 'Niveaux par cycle (Maternelle, Primaire, Secondaire)',
            'sous_modules' => ['niveaux', 'sections', 'options']
        ],
        'matieres' => [
            'name' => 'Matières',
            'description' => 'Gestion des matières, coefficients',
            'sous_modules' => ['coefficient', 'volume_horaire', 'affectation_classe']
        ],
        'cours' => [
            'name' => 'Cours',
            'description' => 'Emploi du temps, affectation des enseignants',
            'sous_modules' => ['emploi_du_temps', 'salle', 'planification']
        ],
        'presences' => [
            'name' => 'Présences / Absences',
            'description' => 'Appel quotidien, justification, motifs RDC',
            'sous_modules' => ['appel', 'justification', 'statistiques', 'sms_alert']
        ],
        'evaluations' => [
            'name' => 'Évaluations',
            'description' => 'Création d\'évaluations (TJ, examens)',
            'sous_modules' => ['type_evaluation', 'programmation', 'note_max']
        ],
        'notes' => [
            'name' => 'Notes',
            'description' => 'Saisie des notes, calcul des moyennes',
            'sous_modules' => ['saisie_notes', 'moyennes', 'coefficient']
        ],
        'bulletins' => [
            'name' => 'Bulletins',
            'description' => 'Génération des bulletins, mentions EPST',
            'sous_modules' => ['generation', 'mentions', 'classement', 'decision']
        ],
        'classements' => [
            'name' => 'Classements',
            'description' => 'Rang des élèves, statistiques',
            'sous_modules' => ['rang_classe', 'ex_aequo', 'meilleurs_eleves']
        ],
        'conduite' => [
            'name' => 'Conduite',
            'description' => 'Note de conduite et appréciations',
            'sous_modules' => ['note_conduite', 'appreciation']
        ],
        'frais_scolaires' => [
            'name' => 'Frais scolaires',
            'description' => 'Gestion des frais, tranches, échéances',
            'sous_modules' => ['frais_inscription', 'mensualites', 'tranches', 'exoneration']
        ],
        'paiements' => [
            'name' => 'Paiements',
            'description' => 'Encaissement des frais, historique',
            'sous_modules' => ['encaissement', 'recu', 'reste_a_payer']
        ],
        'devises' => [
            'name' => 'Devises',
            'description' => 'Gestion des devises (CDF, USD)',
            'sous_modules' => ['taux_change', 'devise_base']
        ],
        'communications' => [
            'name' => 'Communications',
            'description' => 'Messages entre parents et direction, annonces, rapprochement parent-école en temps réel',
            'sous_modules' => ['messages_direction', 'annonces', 'accuses_reception', 'reponses_direction']
        ],
        'messagerie' => [
            'name' => 'Messagerie interne',
            'description' => 'Échange de messages entre parents, élèves et la direction. Permet aux parents de suivre la scolarité de leurs enfants en temps réel et d\'avoir un dialogue direct avec l\'école.',
            'sous_modules' => ['envoyer_message', 'consulter_reponses', 'accuse_lecture', 'pieces_jointes', 'priorite']
        ],
        'directions' => [
            'name' => 'Directions',
            'description' => 'Services administratifs (scolarité, discipline, cantine, santé)',
            'sous_modules' => ['services', 'responsables']
        ],
        'evenements' => [
            'name' => 'Événements',
            'description' => 'Activités scolaires, calendrier',
            'sous_modules' => ['calendrier', 'activites', 'vacances']
        ],
        'utilisateurs' => [
            'name' => 'Utilisateurs',
            'description' => 'Gestion des comptes, rôles, permissions',
            'sous_modules' => ['comptes', 'roles', 'permissions']
        ],
        'abonnement' => [
            'name' => 'Abonnement',
            'description' => 'Souscriptions, plans, facturation',
            'sous_modules' => ['plans', 'factures', 'souscription']
        ],
        'rapports' => [
            'name' => 'Rapports',
            'description' => 'Export PDF/CSV, statistiques',
            'sous_modules' => ['export_pdf', 'statistiques', 'dashboard']
        ],
        'aide' => [
            'name' => 'Centre d\'aide',
            'description' => 'FAQ, articles, tickets support',
            'sous_modules' => ['faq', 'articles', 'tickets']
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
    
    // ✅ DÉCISIONS DE PASSAGE
    protected $decisions = [
        'Admis' => '≥ 50%',
        'Ajourné' => '40% - 49.99% (peut repasser)',
        'Redouble' => '< 40%'
    ];
    
    // ✅ MOTIFS RDC
    protected $motifsRDC = [
        'maladie' => 'Avec certificat médical',
        'deuil' => 'Décès dans la famille',
        'force_majeure' => 'Cas exceptionnels',
        'pluie' => 'Intempéries (spécifique RDC)',
        'autre' => 'Autre motif justifié'
    ];
    
    public function __construct()
    {
        // ← AJOUTÉ : initialisation de l'API key dans le constructeur
        $this->apiKey = env('GROQ_API_KEY');
        
        $this->plateformeNom = $this->getPlateformeNom();
        
        // ✅ Définir le fuseau horaire RDC
        date_default_timezone_set($this->timezone);
        Carbon::setLocale('fr');
    }
    
    public function setUser($user)
    {
        $this->user = $user;
        
        if ($user && $user->personne && $user->personne->etablissement_id) {
            $etablissement = DB::table('etablissements')->find($user->personne->etablissement_id);
            if ($etablissement) {
                $this->etablissementNom = $etablissement->nom;
            }
            
            $niveau = DB::table('niveaux_scolaires')
                ->where('etablissement_id', $user->personne->etablissement_id)
                ->first();
            
            if ($niveau) {
                if (str_starts_with($niveau->code, 'M')) {
                    $this->niveauScolaire = 'maternel';
                } elseif (str_starts_with($niveau->code, 'P')) {
                    $this->niveauScolaire = 'primaire';
                } else {
                    $this->niveauScolaire = 'secondaire';
                }
            }
        }
        
        return $this;
    }
    
    /**
     * ✅ RÉINITIALISER L'ÉTAT DE SALUTATION POUR UNE NOUVELLE CONVERSATION
     */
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
    
    /**
     * ✅ OBTENIR LE NOM DE L'ÉTABLISSEMENT DE L'UTILISATEUR
     */
    private function getEtablissementNom(): string
    {
        if ($this->etablissementNom) {
            return $this->etablissementNom;
        }
        return "votre école";
    }
    
    /**
     * ✅ OBTENIR L'HEURE ACTUELLE EN RDC
     */
    private function getCurrentTime(): Carbon
    {
        return Carbon::now($this->timezone);
    }
    
    /**
     * ✅ OBTENIR LA SALUTATION SELON L'HEURE
     */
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
    
    /**
     * ✅ OBTENIR LE MESSAGE D'ACCUEIL AVEC L'HEURE CORRECTE
     */
    private function getWelcomeMessage(string $nom): string
    {
        $now = $this->getCurrentTime();
        $heure = $now->format('H');
        $minute = $now->format('i');
        $ecole = $this->getEtablissementNom();
        
        $salutation = $this->getSalutation();
        
        if ($heure < 12) {
            $messageMeteo = $this->getMeteoMessage();
            return "{$salutation} {$nom} ! Bienvenue sur {$this->plateformeNom} pour {$ecole}. Il est {$heure}h{$minute}, on commence bien la journée, n'est-ce pas ? {$messageMeteo}";
        } elseif ($heure < 18) {
            return "{$salutation} {$nom} ! Il est {$heure}h{$minute} sur {$this->plateformeNom}. Comment se passe votre après-midi ? Besoin d'envoyer un message à la direction de {$ecole} ?";
        } else {
            return "{$salutation} {$nom} ! Il est {$heure}h{$minute}, belle soirée sur {$this->plateformeNom}. Comment puis-je vous aider ?";
        }
    }
    
    /**
     * ✅ MESSAGE MÉTÉO SELON L'HEURE (contexte RDC)
     */
    private function getMeteoMessage(): string
    {
        $heure = (int)$this->getCurrentTime()->format('H');
        
        $messages = [
            'matin' => [
                'Le soleil se lève sur Kinshasa, j\'espère que vous avez bien dormi.',
                'La circulation commence à s\'animer dans la capitale.',
                'Les motos commencent à circuler, prudence sur la route !',
                'Belle matinée pour travailler sur nos dossiers scolaires.'
            ],
            'pluie' => [
                'La pluie de ce matin a rendu la route un peu difficile, mais je suis ravi de vous voir arrivé.',
                'Il pleut à Kinshasa, j\'espère que vous n\'êtes pas trop mouillé.',
                'Avec cette pluie, les embouteillages doivent être compliqués.'
            ]
        ];
        
        if ($heure < 12 && rand(1, 100) <= 20) {
            return $messages['pluie'][array_rand($messages['pluie'])];
        }
        
        return $messages['matin'][array_rand($messages['matin'])];
    }
    
    /**
     * ✅ DÉTECTER SI LA QUESTION EST UN SALUT
     */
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
            Log::error('Agent IA exception: ' . $e->getMessage());
            return $this->fallbackResponse($question);
        }
    }
    
    /**
     * ✅ RÉPONSE POUR LE PREMIER SALUT
     */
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
    
    /**
     * ✅ RÉPONSE APRÈS UN SALUT (SANS REPETER LE BONJOUR)
     */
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
    
    /**
     * ✅ RÉPONSE NORMALE (SANS SALUTATION)
     */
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
    
    /**
     * ✅ SYSTEM PROMPT SANS SALUTATION (AVEC CONTEXTE MESSAGERIE)
     */
    private function getSystemPromptWithoutGreeting(): string
    {
        $nomPlateforme = $this->plateformeNom;
        $ecole = $this->getEtablissementNom();
        $modulesList = $this->getModulesListForPrompt();
        $mentionsList = $this->getMentionsListForPrompt();
        $motifsList = $this->getMotifsListForPrompt();
        $niveauInfo = $this->getNiveauInfoForPrompt();
        $heureActuelle = $this->getCurrentTime()->format('H:i');
        
        return "Tu es un assistant expert pour **$nomPlateforme**, un logiciel de gestion scolaire en RDC.
L'utilisateur est connecté à **$ecole**.
Il est actuellement {$heureActuelle} (heure de Kinshasa, UTC+2).
$niveauInfo

**RÈGLE IMPORTANTE :**
- NE PAS répéter de salutation (Bonjour, Bonsoir, etc.) car l'utilisateur a déjà salué
- Sois direct et va droit au but
- Reste chaleureux mais sans formule de salutation
- Utilise le nom de l'école \"$ecole\" pour personnaliser

**MODULES DISPONIBLES :**
$modulesList

**💬 MESSAGERIE INTERNE (NOUVEAU) :**
Les parents et élèves peuvent envoyer des messages à la direction de l'école en temps réel :
- Envoyer un message : depuis le tableau de bord → \"Envoyer un message à la direction\"
- Choisir la direction concernée (scolarité, discipline, cantine, etc.)
- Joindre des fichiers (photos, PDF) jusqu'à 20MB
- La direction reçoit une notification et peut répondre
- Les parents reçoivent un accusé de réception
- Possibilité de marquer les messages comme \"urgent\"
- Historique complet des échanges
- Permet aux parents de suivre la scolarité de leurs enfants en temps réel

**MENTIONS EPST (Bulletins) :**
$mentionsList

**DÉCISIONS DE PASSAGE :**
- Admis : ≥ 50%
- Ajourné : 40% - 49.99% (peut repasser)
- Redouble : < 40%

**MOTIFS D'ABSENCE/RETARD (RDC) :**
$motifsList

**Règles :**
- Pour les questions sur la messagerie, explique comment envoyer un message et à qui
- Pour les questions techniques, donne des explications claires et structurées
- Adapte tes réponses selon le rôle de l'utilisateur
- Si tu ne sais pas, propose d'ouvrir un ticket support
- Parle comme un collègue de bureau compétent mais sans répéter les salutations";
    }
    
    /**
     * ✅ BUILD PROMPT SANS SALUTATION
     */
    private function buildPromptWithoutGreeting(string $question): string
    {
        $nom = $this->getUserFirstName();
        $role = $this->getUserRole();
        $ecole = $this->getEtablissementNom();
        
        return "Utilisateur: $nom, rôle: $role, école: $ecole\n\nQuestion: $question\n\nRéponds de manière naturelle, chaleureuse mais sans répéter de salutation (pas de Bonjour/Bonsoir):";
    }
    
    /**
     * ✅ FALLBACK SANS SALUTATION (AVEC CONTEXTE MESSAGERIE)
     */
    private function fallbackResponseWithoutGreeting(string $question): array
    {
        $q = strtolower($question);
        $nom = $this->getUserFirstName();
        $ecole = $this->getEtablissementNom();
        $heure = $this->getCurrentTime()->format('H:i');
        
        // ✅ Messagerie interne
        if (str_contains($q, 'message') || str_contains($q, 'envoyer') || str_contains($q, 'écrire') || str_contains($q, 'direction')) {
            return ['reponse' => "💬 **Envoyer un message à la direction de $ecole** :\n\n1. Allez dans 'Messages' ou 'Contacter la direction'\n2. Cliquez sur 'Nouveau message'\n3. Choisissez la direction concernée (scolarité, discipline, cantine, etc.)\n4. Saisissez l'objet et votre message\n5. Vous pouvez joindre des fichiers (photos, PDF, documents)\n6. Cliquez sur 'Envoyer'\n\n✅ La direction reçoit une notification et vous répondra dans les meilleurs délais.\n\n🔔 Vous recevrez un accusé de réception dès que votre message sera lu.\n\n📱 Vous pouvez aussi consulter l'historique de vos échanges depuis votre tableau de bord.", 'module' => 'fallback', 'confidence' => 0.8];
        }
        
        // ✅ Consulter les réponses
        if (str_contains($q, 'réponse') || str_contains($q, 'reponse') || str_contains($q, 'accusé')) {
            return ['reponse' => "📬 **Consulter les réponses de la direction** :\n\n1. Allez dans 'Messages' ou 'Boîte de réception'\n2. Cliquez sur la conversation pour voir l'historique\n3. Les réponses non lues sont mises en évidence\n4. Vous recevez une notification par email/SMS quand on vous répond\n\n💡 Astuce : Vous pouvez aussi activer les notifications push sur votre téléphone pour être alerté en temps réel.", 'module' => 'fallback', 'confidence' => 0.8];
        }
        
        // ✅ Heure
        if (str_contains($q, 'heure') || str_contains($q, 'temps')) {
            return ['reponse' => "🕐 Il est actuellement {$heure} à Kinshasa.", 'module' => 'fallback', 'confidence' => 0.6];
        }
        
        // ✅ Ça va
        if (str_contains($q, 'ça va') || str_contains($q, 'et toi')) {
            return ['reponse' => "😊 Je vais bien, merci ! De quoi avez-vous besoin concernant {$ecole} ? Vous pouvez aussi envoyer un message à la direction si vous avez une question.", 'module' => 'fallback', 'confidence' => 0.5];
        }
        
        // ✅ Appel
        if (str_contains($q, 'appel') || str_contains($q, 'présence')) {
            return ['reponse' => "📋 **Faire l'appel** :\n1. Allez dans 'Présences' → 'Faire l'appel'\n2. Choisissez la classe et la période (matin/après-midi)\n3. Pour chaque élève : Présent, Absent (avec motif), Retard\n4. Motifs RDC : maladie, deuil, force majeure, pluie\n5. Validez → SMS envoyé aux parents", 'module' => 'fallback', 'confidence' => 0.6];
        }
        
        // ✅ Notes
        if (str_contains($q, 'note')) {
            return ['reponse' => "✏️ **Saisie des notes** :\n1. Allez dans 'Évaluations' → 'Saisie notes'\n2. Sélectionnez l'évaluation (TJ ou examen)\n3. Saisissez les notes pour chaque élève\n4. Le système calcule automatiquement les moyennes avec coefficients\n5. Pour le primaire : notes sur 10/20\n6. Pour le secondaire : coefficients par matière", 'module' => 'fallback', 'confidence' => 0.6];
        }
        
        // ✅ Bulletin
        if (str_contains($q, 'bulletin')) {
            $mentions = implode(', ', array_keys($this->mentionsEPST));
            return ['reponse' => "📄 **Génération des bulletins** :\n- Mentions EPST : $mentions\n- Décisions : Admis (≥50%), Ajourné (40-49%), Redouble (<40%)\n- Classement avec gestion des ex-aequo\n- Export PDF sécurisé avec QR code\n- Inclus : notes, conduite, assiduité", 'module' => 'fallback', 'confidence' => 0.6];
        }
        
        // ✅ Paiement
        if (str_contains($q, 'paiement') || str_contains($q, 'frais')) {
            return ['reponse' => "💰 **Gestion des paiements** :\n- Frais d'inscription, mensualités, tranches\n- Multi-devises : CDF et USD\n- Relevé automatique des restes à payer\n- Reçus PDF imprimables\n- Historique complet des transactions", 'module' => 'fallback', 'confidence' => 0.6];
        }
        
        // ✅ Pluie (motif RDC)
        if (str_contains($q, 'pluie')) {
            return ['reponse' => "☔ Sur {$this->plateformeNom}, vous pouvez enregistrer 'pluie' comme motif d'absence/retard. C'est spécifique à la RDC !", 'module' => 'fallback', 'confidence' => 0.6];
        }
        
        // ✅ Réponse par défaut
        return ['reponse' => "🤔 Je peux vous aider sur :\n\n📋 Présences (appel, justification)\n✏️ Notes (saisie, calcul)\n📄 Bulletins (génération, mentions)\n👨‍🎓 Élèves (inscription, suivi)\n💰 Paiements (frais, encaissements)\n💬 **Messages (envoyer à la direction, suivre réponses)**\n\nQue voulez-vous savoir ?", 'module' => 'fallback', 'confidence' => 0.3];
    }
    
    private function getModulesListForPrompt(): string
    {
        $list = [];
        foreach ($this->modules as $key => $module) {
            $list[] = "- **{$module['name']}** : {$module['description']}";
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
    
    private function getNiveauInfoForPrompt(): string
    {
        if (!$this->niveauScolaire) {
            return "L'établissement gère tous les niveaux (Maternelle, Primaire, Secondaire).";
        }
        
        $infos = [
            'maternel' => "🏫 **Niveau Maternelle** : pas de notes chiffrées, uniquement des appréciations. Les bulletins sont simplifiés avec évaluation par compétences.",
            'primaire' => "📚 **Niveau Primaire** : notes sur 10/20. Passage ENAFEP en 6ème année.",
            'secondaire' => "🎓 **Niveau Secondaire** : sections (Scientifique, Littéraire, Technique), options, coefficients. Passage EXETAT en 6ème année."
        ];
        
        return $infos[$this->niveauScolaire] ?? "L'établissement gère tous les niveaux.";
    }
    
    private function getUserFirstName(): string
    {
        if ($this->user && $this->user->personne && $this->user->personne->nom_complet) {
            $parts = explode(' ', $this->user->personne->nom_complet);
            return $parts[0];
        }
        return 'collègue';
    }
    
    private function getUserRole(): string
    {
        if (!$this->user || !$this->user->role) {
            return 'utilisateur';
        }
        
        $roleMap = [
            'SUPER_ADMIN' => 'super administrateur',
            'ADMIN_ECOLE' => 'administrateur de l\'école',
            'ENSEIGNANT' => 'enseignant',
            'PARENT' => 'parent d\'élève',
            'ELEVE' => 'élève',
        ];
        
        return $roleMap[$this->user->role->code_role] ?? $this->user->role->nom_role ?? 'utilisateur';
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
            // Ignorer les erreurs de sauvegarde
        }
    }
    
    private function detectModule(string $question): string
    {
        $q = strtolower($question);
        
        $keywords = [
            'presences' => ['appel', 'présence', 'absence', 'retard', 'justificatif', 'motif'],
            'notes' => ['note', 'évaluation', 'examen', 'moyenne', 'coefficient'],
            'bulletins' => ['bulletin', 'résultat', 'mention', 'classement', 'rang'],
            'messagerie' => ['message', 'envoyer', 'écrire', 'direction', 'réponse', 'accusé', 'contacter'],
            'eleves' => ['élève', 'inscription', 'transfert', 'dossier'],
            'enseignants' => ['enseignant', 'professeur', 'cours', 'emploi du temps'],
            'paiements' => ['paiement', 'frais', 'facture', 'encaissement', 'reçu'],
            'classes' => ['classe', 'section', 'option', 'niveau'],
            'utilisateurs' => ['compte', 'mot de passe', 'connexion', 'profil']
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
    
    /**
     * ✅ FALLBACK PAR DÉFAUT (AVEC SALUTATION POUR PREMIÈRE INTERACTION)
     */
    private function fallbackResponse(string $question): array
    {
        $q = strtolower($question);
        $nom = $this->getUserFirstName();
        $ecole = $this->getEtablissementNom();
        $heure = $this->getCurrentTime()->format('H:i');
        $salutation = $this->getSalutation();
        
        if ($this->isGreeting($question) && !$this->aDejaSaluer) {
            $this->aDejaSaluer = true;
            return ['reponse' => $this->getWelcomeMessage($nom), 'module' => 'fallback', 'confidence' => 0.6];
        }
        
        if ($this->isGreeting($question) && $this->aDejaSaluer) {
            return ['reponse' => "Je suis là ! Comment puis-je vous aider concernant {$ecole} ? Vous pouvez aussi envoyer un message à la direction si besoin.", 'module' => 'fallback', 'confidence' => 0.6];
        }
        
        // ✅ Messagerie
        if (str_contains($q, 'message') || str_contains($q, 'envoyer') || str_contains($q, 'direction')) {
            return ['reponse' => "💬 **Pour envoyer un message à la direction de $ecole** :\n\nRendez-vous dans l'onglet 'Messages' ou 'Contacter la direction' depuis votre tableau de bord.\n\nVous pourrez :\n- Choisir le service concerné (scolarité, discipline, cantine...)\n- Joindre des documents (jusqu'à 20MB)\n- Suivre l'historique des échanges\n- Recevoir des accusés de lecture\n\nC'est un excellent moyen de rester connecté à la scolarité de votre enfant en temps réel !", 'module' => 'fallback', 'confidence' => 0.7];
        }
        
        // ✅ Heure
        if (str_contains($q, 'heure') || str_contains($q, 'temps')) {
            return ['reponse' => "🕐 Il est actuellement {$heure} à Kinshasa.", 'module' => 'fallback', 'confidence' => 0.6];
        }
        
        // ✅ Ça va
        if (str_contains($q, 'ça va') || str_contains($q, 'et toi')) {
            return ['reponse' => "😊 Je vais bien, merci ! De quoi avez-vous besoin concernant {$ecole} ?", 'module' => 'fallback', 'confidence' => 0.5];
        }
        
        // ✅ Appel
        if (str_contains($q, 'appel') || str_contains($q, 'présence')) {
            return ['reponse' => "📋 **Faire l'appel** :\n1. Allez dans 'Présences' → 'Faire l'appel'\n2. Choisissez la classe et la période (matin/après-midi)\n3. Pour chaque élève : Présent, Absent (avec motif), Retard\n4. Motifs RDC : maladie, deuil, force majeure, pluie\n5. Validez → SMS envoyé aux parents", 'module' => 'fallback', 'confidence' => 0.6];
        }
        
        // ✅ Réponse par défaut
        return ['reponse' => "🤔 Je peux vous aider sur :\n\n📋 Présences (appel, justification)\n✏️ Notes (saisie, calcul)\n📄 Bulletins (génération, mentions)\n👨‍🎓 Élèves (inscription, suivi)\n💰 Paiements (frais, encaissements)\n💬 **Messages (envoyer à la direction)**\n\nQue voulez-vous savoir ?", 'module' => 'fallback', 'confidence' => 0.3];
    }
}