<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Absence;
use App\Models\AnneesScolaire;
use App\Models\Bulletin;
use App\Models\Cour;
use App\Models\Eleve;
use App\Models\Note;
use App\Models\Paiement;
use App\Models\PeriodesScolaire;
use App\Models\Utilisateur;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

/**
 * @OA\Info(
 *     title="API SchoolApp RDC",
 *     version="1.0.0",
 *     description="API pour l'application mobile Windev - Gestion scolaire RDC"
 * )
 * @OA\Server(
 *     url="http://eecole.test/api",
 *     description="Serveur local de développement"
 * )
 * @OA\Tag(
 *     name="Authentification",
 *     description="Endpoints de connexion et déconnexion"
 * )
 * @OA\Tag(
 *     name="Élève",
 *     description="Consultation des données de l'élève"
 * )
 * @OA\SecurityScheme(
 *     securityScheme="bearerAuth",
 *     type="http",
 *     scheme="bearer",
 *     bearerFormat="JWT",
 *     description="Entrez votre token dans le format: Bearer <token>"
 * )
 */
class MobileEleveController extends Controller
{
    /**
     * @OA\Post(
     *     path="/mobile/login",
     *     summary="Connexion de l'élève",
     *     description="Authentifie un élève et retourne un token d'accès",
     *     operationId="login",
     *     tags={"Authentification"},
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"username","password"},
     *             @OA\Property(property="username", type="string", example="Jean Dupont", description="Nom complet de l'élève"),
     *             @OA\Property(property="password", type="string", example="00000", description="Mot de passe"),
     *             @OA\Property(property="device_id", type="string", example="ABC123XYZ", description="Identifiant de l'appareil (optionnel)")
     *         )
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Connexion réussie",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="message", type="string", example="Connexion réussie"),
     *             @OA\Property(
     *                 property="data",
     *                 type="object",
     *                 @OA\Property(property="token", type="string", example="eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9..."),
     *                 @OA\Property(
     *                     property="utilisateur",
     *                     type="object",
     *                     @OA\Property(property="id", type="integer", example=1),
     *                     @OA\Property(property="username", type="string", example="Jean Dupont"),
     *                     @OA\Property(property="nom", type="string", example="Jean Dupont"),
     *                     @OA\Property(property="email", type="string", example="jean.dupont@email.com")
     *                 ),
     *                 @OA\Property(
     *                     property="eleve",
     *                     type="object",
     *                     @OA\Property(property="id", type="integer", example=1),
     *                     @OA\Property(property="matricule", type="string", example="EL-2024-001"),
     *                     @OA\Property(property="classe", type="string", example="3ème A"),
     *                     @OA\Property(property="option", type="string", example="Bio-Chimie"),
     *                     @OA\Property(property="etablissement", type="string", example="Complexe Scolaire de Démonstration")
     *                 )
     *             )
     *         )
     *     ),
     *     @OA\Response(
     *         response=401,
     *         description="Identifiants incorrects",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=false),
     *             @OA\Property(property="message", type="string", example="Identifiants incorrects")
     *         )
     *     ),
     *     @OA\Response(
     *         response=403,
     *         description="Compte désactivé",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=false),
     *             @OA\Property(property="message", type="string", example="Compte désactivé")
     *         )
     *     ),
     *     @OA\Response(
     *         response=422,
     *         description="Données invalides",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=false),
     *             @OA\Property(property="message", type="string", example="Données incomplètes"),
     *             @OA\Property(property="errors", type="object")
     *         )
     *     )
     * )
     */
    public function login(Request $request)
    {
        try {
            // 🔍 DEBUG : Voir ce que reçoit Laravel
            Log::info('=== TENTATIVE DE CONNEXION ===');
            Log::info('Données brutes reçues:', [
                'all' => $request->all(),
                'json' => $request->getContent(),
                'headers' => $request->headers->all(),
                'method' => $request->method(),
                'url' => $request->fullUrl()
            ]);

            // Validation
            $validator = Validator::make($request->all(), [
                'username' => 'required|string',
                'password' => 'required|string',
                'device_id' => 'nullable|string|max:255'
            ]);

            if ($validator->fails()) {
                // 🔍 DEBUG : Voir les erreurs de validation
                Log::error('ÉCHEC VALIDATION - 422:', [
                    'errors' => $validator->errors()->toArray(),
                    'données_reçues' => $request->all()
                ]);
                
                return $this->errorResponse('Données incomplètes', $validator->errors(), 422);
            }

            // 🔍 DEBUG : Validation réussie
            Log::info('VALIDATION RÉUSSIE', [
                'username' => $request->username,
                'has_password' => !empty($request->password)
            ]);

            // Recherche et vérification de l'utilisateur - MODIFIÉ POUR ACCEPTER LE NOM COMPLET
            $utilisateur = $this->findAndValidateUser($request->username, $request->password);
            
            if (!$utilisateur) {
                Log::warning('UTILISATEUR NON TROUVÉ ou MDP INCORRECT', [
                    'username' => $request->username
                ]);
                return $this->errorResponse('Identifiants incorrects', null, 401);
            }

            // 🔍 DEBUG : Utilisateur trouvé
            Log::info('UTILISATEUR TROUVÉ', [
                'user_id' => $utilisateur->id,
                'username' => $utilisateur->username,
                'email' => $utilisateur->email,
                'actif' => $utilisateur->actif,
                'role' => $utilisateur->role->code_role ?? null,
                'eleve_id' => $utilisateur->eleve_id
            ]);

            // Vérification des accès élève
            $validationAcces = $this->validateEleveAccess($utilisateur);
            if ($validationAcces !== true) {
                Log::warning('ACCÈS ÉLÈVE REFUSÉ', [
                    'user_id' => $utilisateur->id,
                    'raison' => $validationAcces
                ]);
                return $validationAcces;
            }

            // Récupération des données de l'élève
            $eleve = $this->loadEleveData($utilisateur->eleve_id);
            if (!$eleve) {
                Log::error('ÉLÈVE NON TROUVÉ', [
                    'user_id' => $utilisateur->id,
                    'eleve_id' => $utilisateur->eleve_id
                ]);
                return $this->errorResponse('Profil élève non trouvé.', null, 404);
            }

            // Vérification du statut de l'élève
            if ($eleve->statut !== 'actif') {
                Log::warning('ÉLÈVE INACTIF', [
                    'eleve_id' => $eleve->id,
                    'statut' => $eleve->statut
                ]);
                return $this->errorResponse('Ce compte élève n\'est pas actif.', null, 403);
            }

            // 🔍 DEBUG : Élève trouvé et actif
            Log::info('ÉLÈVE VALIDE', [
                'eleve_id' => $eleve->id,
                'matricule' => $eleve->matricule,
                'nom' => $eleve->personne->nom_complet ?? 'N/A',
                'classe' => $eleve->classe_actuelle->nom ?? 'N/A'
            ]);

            // Génération du token et mise à jour
            $token = $this->updateUserToken($utilisateur);

            // Enregistrement du device si fourni
            if ($request->has('device_id') && !empty($request->device_id)) {
                $this->enregistrerDevice($utilisateur->id, $request->device_id);
                Log::info('DEVICE ENREGISTRÉ', [
                    'user_id' => $utilisateur->id,
                    'device_id' => $request->device_id
                ]);
            }

            // Construction de la réponse
            $responseData = $this->buildLoginResponse($utilisateur, $eleve);

            // 🔍 DEBUG : Succès final
            Log::info('✅ CONNEXION RÉUSSIE', [
                'user_id' => $utilisateur->id,
                'eleve_id' => $eleve->id,
                'token_généré' => substr($token, 0, 20) . '...'
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Connexion réussie',
                'data' => $responseData
            ]);

        } catch (\Exception $e) {
            Log::error('❌ ERREUR EXCEPTION LORS DE LA CONNEXION', [
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => $e->getTraceAsString()
            ]);

            return $this->errorResponse(
                'Une erreur est survenue lors de la connexion. Veuillez réessayer.',
                null,
                500
            );
        }
    }

    /**
     * ==================== MÉTHODES PRIVÉES POUR LE LOGIN ====================
     */

/**
 * Recherche et valide l'utilisateur - Connexion par username OU email
 */
private function findAndValidateUser($login, $password)
{
    Log::info('🔍 RECHERCHE UTILISATEUR:', ['login' => $login]);
    
    // Recherche par username OU par email
    $utilisateur = Utilisateur::where('username', $login)
        ->orWhere('email', $login)
        ->with(['role', 'personne'])
        ->first();

    if (!$utilisateur) {
        Log::warning('❌ Utilisateur non trouvé', ['login' => $login]);
        return null;
    }

    // Vérification du mot de passe
    if (!Hash::check($password, $utilisateur->password_hash)) {
        Log::warning('❌ Mot de passe incorrect', [
            'login' => $login,
            'user_id' => $utilisateur->id
        ]);
        return null;
    }

    Log::info('✅ Connexion réussie', [
        'user_id' => $utilisateur->id,
        'username' => $utilisateur->username,
        'email' => $utilisateur->email,
        'role' => $utilisateur->role->code_role ?? null
    ]);

    return $utilisateur;
}

    /**
     * Valide les accès de l'élève
     */
    private function validateEleveAccess($utilisateur)
    {
        // Vérification du statut du compte
        if (!$utilisateur->actif) {
            return $this->errorResponse(
                'Votre compte est désactivé. Veuillez contacter l\'administration.',
                null,
                403
            );
        }

        // Vérification du rôle (doit être élève)
        if ($utilisateur->role->code_role !== 'ELEVE' && !$utilisateur->eleve_id) {
            return $this->errorResponse(
                'Ce compte n\'a pas accès à l\'espace élève.',
                null,
                403
            );
        }

        return true;
    }

    /**
     * Charge les données de l'élève avec ses relations
     */
    private function loadEleveData($eleveId)
    {
        return Eleve::with([
            'personne',
            'classe_actuelle' => function($q) {
                $q->with(['niveau', 'section', 'option', 'annees_scolaire']);
            },
            'inscription' => function($q) {
                $q->with(['etablissement']);
            }
        ])->find($eleveId);
    }

    /**
     * Met à jour le token de l'utilisateur
     */
    private function updateUserToken($utilisateur)
    {
        $token = hash('sha256', $utilisateur->id . Str::random(40) . time());
        
        $utilisateur->api_token = $token;
        $utilisateur->derniere_connexion = now();
        $utilisateur->save();

        return $token;
    }

    /**
     * Construit la réponse de connexion
     */
    private function buildLoginResponse($utilisateur, $eleve)
    {
        // Récupération de l'année scolaire en cours
        $anneeEnCours = AnneesScolaire::where('statut', 'en_cours')
            ->where('etablissement_id', $eleve->inscription->etablissement_id ?? 1)
            ->first();

        return [
            'token' => $utilisateur->api_token,
            'utilisateur' => [
                'id' => $utilisateur->id,
                'username' => $utilisateur->username,
                'nom' => $utilisateur->personne->nom_complet ?? $eleve->inscription->nom_complet_eleve,
                'email' => $utilisateur->email,
                'telephone' => $utilisateur->telephone,
            ],
            'eleve' => [
                'id' => $eleve->id,
                'matricule' => $eleve->matricule,
                'nom_complet' => $eleve->personne->nom_complet ?? $eleve->inscription->nom_complet_eleve,
                'date_naissance' => $eleve->inscription->date_naissance_eleve ?? null,
                'lieu_naissance' => $eleve->inscription->lieu_naissance_eleve ?? null,
                'sexe' => $eleve->inscription->sexe_eleve ?? null,
                'nationalite' => $eleve->inscription->nationalite_eleve ?? null,
                'adresse' => $eleve->inscription->adresse_eleve ?? null,
                'regime' => $eleve->regime,
                'statut' => $eleve->statut,
                'photo' => $eleve->inscription->photo_path_eleve ? 
                          url('storage/' . $eleve->inscription->photo_path_eleve) : null,
            ],
            'classe' => $eleve->classe_actuelle ? [
                'id' => $eleve->classe_actuelle->id,
                'nom' => $eleve->classe_actuelle->nom,
                'code' => $eleve->classe_actuelle->code_classe,
                'niveau' => $eleve->classe_actuelle->niveau->nom ?? null,
                'section' => $eleve->classe_actuelle->section->nom_section ?? null,
                'option' => $eleve->classe_actuelle->option->nom_option ?? null,
                'lettre' => $eleve->classe_actuelle->section_lettre ?? null,
                'salle' => $eleve->classe_actuelle->salle,
            ] : null,
            'etablissement' => $eleve->inscription->etablissement ? [
                'id' => $eleve->inscription->etablissement->id,
                'nom' => $eleve->inscription->etablissement->nom,
                'sigle' => $eleve->inscription->etablissement->sigle,
                'telephone' => $eleve->inscription->etablissement->telephone,
                'email' => $eleve->inscription->etablissement->email,
            ] : null,
            'annee_scolaire' => $anneeEnCours ? [
                'id' => $anneeEnCours->id,
                'annee' => $anneeEnCours->annee,
                'date_debut' => $anneeEnCours->date_debut,
                'date_fin' => $anneeEnCours->date_fin,
            ] : null,
            'parents' => $this->getParents($eleve->id),
        ];
    }

    /**
     * Méthode utilitaire pour les réponses d'erreur
     */
    private function errorResponse($message, $errors = null, $statusCode = 400)
    {
        $response = [
            'success' => false,
            'message' => $message
        ];

        if ($errors) {
            $response['errors'] = $errors;
        }

        return response()->json($response, $statusCode);
    }

    /**
     * @OA\Post(
     *     path="/mobile/logout",
     *     summary="Déconnexion",
     *     description="Déconnecte l'utilisateur et invalide son token",
     *     operationId="logout",
     *     tags={"Authentification"},
     *     security={{"bearerAuth":{}}},
     *     @OA\Response(
     *         response=200,
     *         description="Déconnexion réussie",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="message", type="string", example="Déconnexion réussie")
     *         )
     *     ),
     *     @OA\Response(
     *         response=401,
     *         description="Non authentifié"
     *     )
     * )
     */
    public function logout(Request $request)
    {
        try {
            $utilisateur = $this->getUserFromToken($request);
            
            if ($utilisateur) {
                $utilisateur->api_token = null;
                $utilisateur->save();
                
                Log::info('Déconnexion réussie', ['user_id' => $utilisateur->id]);
            }

            return response()->json([
                'success' => true,
                'message' => 'Déconnexion réussie'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la déconnexion'
            ], 500);
        }
    }

    /**
     * @OA\Get(
     *     path="/mobile/verify-token",
     *     summary="Vérifier la validité du token",
     *     description="Vérifie si le token d'authentification est toujours valide",
     *     operationId="verifyToken",
     *     tags={"Authentification"},
     *     security={{"bearerAuth":{}}},
     *     @OA\Response(
     *         response=200,
     *         description="Token valide",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="message", type="string", example="Token valide"),
     *             @OA\Property(
     *                 property="data",
     *                 type="object",
     *                 @OA\Property(property="user_id", type="integer", example=1),
     *                 @OA\Property(property="username", type="string", example="Jean Dupont")
     *             )
     *         )
     *     ),
     *     @OA\Response(
     *         response=401,
     *         description="Token invalide ou expiré"
     *     )
     * )
     */
    public function verifyToken(Request $request)
    {
        try {
            $utilisateur = $this->getUserFromToken($request);
            
            if (!$utilisateur) {
                return response()->json([
                    'success' => false,
                    'message' => 'Token invalide ou expiré'
                ], 401);
            }

            // Vérifier l'expiration du token (24h)
            $derniereConnexion = $utilisateur->derniere_connexion;
            if ($derniereConnexion && $derniereConnexion < now()->subHours(24)) {
                $utilisateur->api_token = null;
                $utilisateur->save();
                
                return response()->json([
                    'success' => false,
                    'message' => 'Session expirée. Veuillez vous reconnecter.'
                ], 401);
            }

            return response()->json([
                'success' => true,
                'message' => 'Token valide',
                'data' => [
                    'user_id' => $utilisateur->id,
                    'username' => $utilisateur->username,
                    'nom_complet' => $utilisateur->personne->nom_complet ?? null,
                    'role' => $utilisateur->role->code_role ?? null,
                    'expires_at' => $derniereConnexion ? $derniereConnexion->addHours(24)->toDateTimeString() : null
                ]
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la vérification du token'
            ], 500);
        }
    }

    /**
     * @OA\Get(
     *     path="/mobile/profile",
     *     summary="Profil complet de l'élève",
     *     description="Récupère les informations complètes de l'élève connecté",
     *     operationId="profile",
     *     tags={"Élève"},
     *     security={{"bearerAuth":{}}},
     *     @OA\Response(
     *         response=200,
     *         description="Profil récupéré avec succès",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(
     *                 property="data",
     *                 type="object",
     *                 @OA\Property(property="id", type="integer", example=1),
     *                 @OA\Property(property="matricule", type="string", example="EL-2024-001"),
     *                 @OA\Property(property="nom_complet", type="string", example="Jean Dupont"),
     *                 @OA\Property(property="date_naissance", type="string", example="2010-05-15"),
     *                 @OA\Property(property="lieu_naissance", type="string", example="Kinshasa"),
     *                 @OA\Property(property="sexe", type="string", example="M"),
     *                 @OA\Property(property="nationalite", type="string", example="Congolaise"),
     *                 @OA\Property(property="adresse", type="string", example="12, Avenue de l'école"),
     *                 @OA\Property(property="telephone_urgence", type="string", example="+243812345678"),
     *                 @OA\Property(property="regime", type="string", example="externe"),
     *                 @OA\Property(property="statut", type="string", example="actif"),
     *                 @OA\Property(property="photo", type="string", example="http://eecole.test/storage/photos/eleve1.jpg"),
     *                 @OA\Property(
     *                     property="classe",
     *                     type="object",
     *                     @OA\Property(property="id", type="integer", example=5),
     *                     @OA\Property(property="nom", type="string", example="3ème A"),
     *                     @OA\Property(property="niveau", type="string", example="3ème Humanités"),
     *                     @OA\Property(property="section", type="string", example="Scientifique"),
     *                     @OA\Property(property="option", type="string", example="Bio-Chimie"),
     *                     @OA\Property(property="salle", type="string", example="101")
     *                 ),
     *                 @OA\Property(
     *                     property="etablissement",
     *                     type="object",
     *                     @OA\Property(property="nom", type="string", example="Complexe Scolaire de Démonstration"),
     *                     @OA\Property(property="sigle", type="string", example="CSD"),
     *                     @OA\Property(property="telephone", type="string", example="+243123456789")
     *                 ),
     *                 @OA\Property(
     *                     property="parents",
     *                     type="array",
     *                     @OA\Items(
     *                         type="object",
     *                         @OA\Property(property="nom", type="string", example="Pierre Dupont"),
     *                         @OA\Property(property="telephone", type="string", example="+243812345679"),
     *                         @OA\Property(property="lien", type="string", example="père")
     *                     )
     *                 )
     *             )
     *         )
     *     ),
     *     @OA\Response(
     *         response=401,
     *         description="Non authentifié"
     *     )
     * )
     */
    public function profile(Request $request)
    {
        try {
            $utilisateur = $this->getUserFromToken($request);
            
            if (!$utilisateur) {
                return response()->json([
                    'success' => false,
                    'message' => 'Non authentifié'
                ], 401);
            }

            $eleve = Eleve::with([
                'personne',
                'classe_actuelle' => function($q) {
                    $q->with(['niveau', 'section', 'option']);
                },
                'inscription' => function($q) {
                    $q->with(['etablissement']);
                }
            ])->find($utilisateur->eleve_id);

            if (!$eleve) {
                return response()->json([
                    'success' => false,
                    'message' => 'Élève non trouvé'
                ], 404);
            }

            // Récupérer les parents
            $parents = DB::table('parent_eleve as pe')
                ->join('parents as p', 'p.id', '=', 'pe.parent_id')
                ->join('inscriptions as i', 'i.id', '=', 'p.inscription_id')
                ->where('pe.eleve_id', $eleve->id)
                ->select(
                    'i.nom_complet_parent as nom',
                    'i.telephone_parent as telephone',
                    'i.email_parent as email',
                    'i.lien_legal as lien',
                    'i.profession_parent as profession'
                )
                ->get();

            $data = [
                'id' => $eleve->id,
                'matricule' => $eleve->matricule,
                'nom_complet' => $eleve->personne->nom_complet ?? $eleve->inscription->nom_complet_eleve,
                'date_naissance' => $eleve->inscription->date_naissance_eleve,
                'lieu_naissance' => $eleve->inscription->lieu_naissance_eleve,
                'sexe' => $eleve->inscription->sexe_eleve,
                'nationalite' => $eleve->inscription->nationalite_eleve,
                'adresse' => $eleve->inscription->adresse_eleve,
                'telephone_urgence' => $eleve->inscription->telephone_urgence,
                'regime' => $eleve->regime,
                'statut' => $eleve->statut,
                'groupe_sanguin' => $eleve->groupe_sanguin,
                'allergies' => $eleve->allergies,
                'photo' => $eleve->inscription->photo_path_eleve ? 
                          url('storage/' . $eleve->inscription->photo_path_eleve) : null,
                'classe' => $eleve->classe_actuelle ? [
                    'id' => $eleve->classe_actuelle->id,
                    'nom' => $eleve->classe_actuelle->nom,
                    'niveau' => $eleve->classe_actuelle->niveau->nom ?? null,
                    'section' => $eleve->classe_actuelle->section->nom_section ?? null,
                    'option' => $eleve->classe_actuelle->option->nom_option ?? null,
                    'salle' => $eleve->classe_actuelle->salle,
                ] : null,
                'etablissement' => $eleve->inscription->etablissement ? [
                    'nom' => $eleve->inscription->etablissement->nom,
                    'sigle' => $eleve->inscription->etablissement->sigle,
                    'telephone' => $eleve->inscription->etablissement->telephone,
                    'email' => $eleve->inscription->etablissement->email,
                    'logo' => $eleve->inscription->etablissement->logo_url ? 
                             url('storage/' . $eleve->inscription->etablissement->logo_url) : null,
                ] : null,
                'parents' => $parents,
            ];

            return response()->json([
                'success' => true,
                'data' => $data
            ]);

        } catch (\Exception $e) {
            Log::error('Erreur profile', ['message' => $e->getMessage()]);
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la récupération du profil'
            ], 500);
        }
    }

    /**
     * @OA\Get(
     *     path="/mobile/dashboard",
     *     summary="Tableau de bord",
     *     description="Récupère les informations résumées pour le tableau de bord",
     *     operationId="dashboard",
     *     tags={"Élève"},
     *     security={{"bearerAuth":{}}},
     *     @OA\Response(
     *         response=200,
     *         description="Tableau de bord récupéré avec succès",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(
     *                 property="data",
     *                 type="object",
     *                 @OA\Property(
     *                     property="resume",
     *                     type="object",
     *                     @OA\Property(
     *                         property="absences",
     *                         type="object",
     *                         @OA\Property(property="non_justifiees", type="integer", example=2),
     *                         @OA\Property(property="justifiees", type="integer", example=1),
     *                         @OA\Property(property="total", type="integer", example=3)
     *                     ),
     *                     @OA\Property(
     *                         property="dernier_bulletin",
     *                         type="object",
     *                         @OA\Property(property="periode", type="string", example="P2"),
     *                         @OA\Property(property="pourcentage", type="number", example=75.5),
     *                         @OA\Property(property="rang", type="integer", example=8)
     *                     ),
     *                     @OA\Property(
     *                         property="prochain_paiement",
     *                         type="object",
     *                         @OA\Property(property="montant", type="number", example=50000),
     *                         @OA\Property(property="date", type="string", example="2024-12-15"),
     *                         @OA\Property(property="statut", type="string", example="en_attente")
     *                     )
     *                 ),
     *                 @OA\Property(
     *                     property="notes_recentes",
     *                     type="array",
     *                     @OA\Items(
     *                         type="object",
     *                         @OA\Property(property="matiere", type="string", example="Mathématiques"),
     *                         @OA\Property(property="valeur", type="number", example=15.5),
     *                         @OA\Property(property="sur", type="number", example=20),
     *                         @OA\Property(property="date", type="string", example="2024-11-15")
     *                     )
     *                 ),
     *                 @OA\Property(
     *                     property="periode_active",
     *                     type="object",
     *                     @OA\Property(property="nom", type="string", example="P2"),
     *                     @OA\Property(property="date_debut", type="string", example="2024-10-16"),
     *                     @OA\Property(property="date_fin", type="string", example="2024-11-30")
     *                 )
     *             )
     *         )
     *     ),
     *     @OA\Response(
     *         response=401,
     *         description="Non authentifié"
     *     )
     * )
     */
    public function dashboard(Request $request)
    {
        try {
            $eleve = $this->getAuthenticatedEleve($request);
            
            if (!$eleve) {
                return response()->json([
                    'success' => false,
                    'message' => 'Non authentifié'
                ], 401);
            }

            // Récupérer l'année et la période en cours
            $anneeEnCours = AnneesScolaire::where('statut', 'en_cours')->first();
            $periodeEnCours = PeriodesScolaire::where('statut', 'en_cours')
                ->where('annee_scolaire_id', $anneeEnCours->id ?? 0)
                ->first();

            // Statistiques des absences
            $absencesNonJustifiees = Absence::where('eleve_id', $eleve->id)
                ->where('justifiee', false)
                ->count();

            $absencesJustifiees = Absence::where('eleve_id', $eleve->id)
                ->where('justifiee', true)
                ->count();

            // Dernier bulletin
            $dernierBulletin = Bulletin::where('eleve_id', $eleve->id)
                ->with(['periode'])
                ->orderBy('date_edition', 'desc')
                ->first();

            // Prochain paiement (le plus récent non payé)
            $prochainPaiement = Paiement::where('eleve_id', $eleve->id)
                ->where('statut', '!=', 'complet')
                ->orderBy('date_paiement', 'desc')
                ->first();

            // 5 dernières notes
            $notesRecentes = Note::where('eleve_id', $eleve->id)
                ->with(['cours.matiere'])
                ->orderBy('date_evaluation', 'desc')
                ->limit(5)
                ->get()
                ->map(function($note) {
                    return [
                        'matiere' => $note->cours->matiere->nom ?? 'Inconnue',
                        'valeur' => floatval($note->valeur),
                        'sur' => floatval($note->valeur_sur),
                        'date' => $note->date_evaluation,
                    ];
                });

            return response()->json([
                'success' => true,
                'data' => [
                    'resume' => [
                        'absences' => [
                            'non_justifiees' => $absencesNonJustifiees,
                            'justifiees' => $absencesJustifiees,
                            'total' => $absencesNonJustifiees + $absencesJustifiees,
                        ],
                        'dernier_bulletin' => $dernierBulletin ? [
                            'periode' => $dernierBulletin->periode->periode ?? '',
                            'pourcentage' => $dernierBulletin->pourcentage,
                            'rang' => $dernierBulletin->place_classe,
                            'date' => $dernierBulletin->date_edition,
                        ] : null,
                        'prochain_paiement' => $prochainPaiement ? [
                            'montant' => floatval($prochainPaiement->montant_paye),
                            'date' => $prochainPaiement->date_paiement,
                            'statut' => $prochainPaiement->statut,
                        ] : null,
                    ],
                    'notes_recentes' => $notesRecentes,
                    'periode_active' => $periodeEnCours ? [
                        'nom' => $periodeEnCours->periode,
                        'date_debut' => $periodeEnCours->date_debut,
                        'date_fin' => $periodeEnCours->date_fin,
                    ] : null,
                ]
            ]);

        } catch (\Exception $e) {
            Log::error('Erreur dashboard', ['message' => $e->getMessage()]);
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors du chargement du tableau de bord'
            ], 500);
        }
    }

    /**
     * @OA\Get(
     *     path="/mobile/notes",
     *     summary="Notes de l'élève",
     *     description="Récupère toutes les notes de l'élève connecté",
     *     operationId="notes",
     *     tags={"Élève"},
     *     security={{"bearerAuth":{}}},
     *     @OA\Parameter(
     *         name="periode_id",
     *         in="query",
     *         description="Filtrer par période",
     *         required=false,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Parameter(
     *         name="trimestre_id",
     *         in="query",
     *         description="Filtrer par trimestre",
     *         required=false,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Notes récupérées avec succès",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(
     *                 property="data",
     *                 type="array",
     *                 @OA\Items(
     *                     type="object",
     *                     @OA\Property(property="matiere_id", type="integer", example=1),
     *                     @OA\Property(property="matiere_nom", type="string", example="Mathématiques"),
     *                     @OA\Property(property="matiere_code", type="string", example="MATH"),
     *                     @OA\Property(property="coefficient", type="number", example=4),
     *                     @OA\Property(
     *                         property="notes",
     *                         type="array",
     *                         @OA\Items(
     *                             type="object",
     *                             @OA\Property(property="id", type="integer", example=1),
     *                             @OA\Property(property="valeur", type="number", example=15.5),
     *                             @OA\Property(property="sur", type="number", example=20),
     *                             @OA\Property(property="pourcentage", type="number", example=77.5),
     *                             @OA\Property(property="periode", type="string", example="P2"),
     *                             @OA\Property(property="date", type="string", example="2024-11-15"),
     *                             @OA\Property(property="type", type="string", example="Devoir")
     *                         )
     *                     )
     *                 )
     *             )
     *         )
     *     ),
     *     @OA\Response(
     *         response=401,
     *         description="Non authentifié"
     *     )
     * )
     */
    public function notes(Request $request)
    {
        try {
            $eleve = $this->getAuthenticatedEleve($request);
            
            if (!$eleve) {
                return response()->json([
                    'success' => false,
                    'message' => 'Non authentifié'
                ], 401);
            }

            $periodeId = $request->input('periode_id');
            $trimestreId = $request->input('trimestre_id');

            $query = Note::where('eleve_id', $eleve->id)
                ->with([
                    'cours.matiere',
                    'periode'
                ]);

            if ($periodeId) {
                $query->where('periode_id', $periodeId);
            }

            if ($trimestreId) {
                $query->whereHas('periode', function($q) use ($trimestreId) {
                    $q->where('trimestre_id', $trimestreId);
                });
            }

            $notes = $query->orderBy('date_evaluation', 'desc')->get();

            // Grouper par matière
            $grouped = [];
            foreach ($notes as $note) {
                $matiereId = $note->cours->matiere->id ?? 0;
                
                if (!isset($grouped[$matiereId])) {
                    $grouped[$matiereId] = [
                        'matiere_id' => $matiereId,
                        'matiere_nom' => $note->cours->matiere->nom ?? 'Inconnue',
                        'matiere_code' => $note->cours->matiere->code ?? '',
                        'coefficient' => $note->cours->matiere->coefficient ?? 1,
                        'notes' => []
                    ];
                }

                $grouped[$matiereId]['notes'][] = [
                    'id' => $note->id,
                    'valeur' => floatval($note->valeur),
                    'sur' => floatval($note->valeur_sur),
                    'pourcentage' => $note->valeur_sur > 0 ? round(($note->valeur / $note->valeur_sur) * 100, 2) : 0,
                    'periode' => $note->periode->periode ?? '',
                    'date' => $note->date_evaluation,
                    'type' => $this->getTypeEvaluation($note->type_evaluation_id),
                ];
            }

            return response()->json([
                'success' => true,
                'data' => array_values($grouped)
            ]);

        } catch (\Exception $e) {
            Log::error('Erreur notes', ['message' => $e->getMessage()]);
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors du chargement des notes'
            ], 500);
        }
    }

    /**
     * @OA\Get(
     *     path="/mobile/emploi-du-temps",
     *     summary="Emploi du temps",
     *     description="Récupère l'emploi du temps de l'élève pour la semaine",
     *     operationId="emploiDuTemps",
     *     tags={"Élève"},
     *     security={{"bearerAuth":{}}},
     *     @OA\Response(
     *         response=200,
     *         description="Emploi du temps récupéré avec succès",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(
     *                 property="data",
     *                 type="object",
     *                 @OA\Property(
     *                     property="lundi",
     *                     type="array",
     *                     @OA\Items(
     *                         type="object",
     *                         @OA\Property(property="heure", type="string", example="08:00-10:00"),
     *                         @OA\Property(property="matiere", type="string", example="Mathématiques"),
     *                         @OA\Property(property="enseignant", type="string", example="M. Kabongo"),
     *                         @OA\Property(property="salle", type="string", example="101"),
     *                         @OA\Property(property="couleur", type="string", example="#3454d1")
     *                     )
     *                 ),
     *                 @OA\Property(
     *                     property="mardi",
     *                     type="array",
     *                     @OA\Items(type="object")
     *                 ),
     *                 @OA\Property(
     *                     property="mercredi",
     *                     type="array",
     *                     @OA\Items(type="object")
     *                 ),
     *                 @OA\Property(
     *                     property="jeudi",
     *                     type="array",
     *                     @OA\Items(type="object")
     *                 ),
     *                 @OA\Property(
     *                     property="vendredi",
     *                     type="array",
     *                     @OA\Items(type="object")
     *                 ),
     *                 @OA\Property(
     *                     property="samedi",
     *                     type="array",
     *                     @OA\Items(type="object")
     *                 )
     *             )
     *         )
     *     ),
     *     @OA\Response(
     *         response=401,
     *         description="Non authentifié"
     *     ),
     *     @OA\Response(
     *         response=404,
     *         description="Aucune classe associée"
     *     )
     * )
     */
    public function emploiDuTemps(Request $request)
    {
        try {
            $eleve = $this->getAuthenticatedEleve($request);
            
            if (!$eleve) {
                return response()->json([
                    'success' => false,
                    'message' => 'Non authentifié'
                ], 401);
            }

            if (!$eleve->classe_actuelle) {
                return response()->json([
                    'success' => false,
                    'message' => 'Aucune classe associée'
                ], 404);
            }

            // Récupérer les cours de la classe
            $cours = Cour::where('classe_id', $eleve->classe_actuelle->id)
                ->with(['matiere', 'enseignant'])
                ->orderBy('jour_semaine')
                ->orderBy('heure_debut')
                ->get();

            // Organisation par jour
            $jours = ['lundi', 'mardi', 'mercredi', 'jeudi', 'vendredi', 'samedi'];
            $emploi = [];

            foreach ($jours as $jour) {
                $coursJour = $cours->where('jour_semaine', $jour);
                
                $emploi[$jour] = $coursJour->map(function($c) {
                    return [
                        'id' => $c->id,
                        'heure_debut' => substr($c->heure_debut, 0, 5),
                        'heure_fin' => substr($c->heure_fin, 0, 5),
                        'heure' => substr($c->heure_debut, 0, 5) . '-' . substr($c->heure_fin, 0, 5),
                        'matiere' => $c->matiere->nom ?? 'Inconnue',
                        'code_matiere' => $c->matiere->code ?? '',
                        'enseignant' => $c->enseignant->nom_complet ?? '',
                        'salle' => $c->salle ?? '',
                        'couleur' => $this->getMatiereCouleur($c->matiere->nom ?? ''),
                    ];
                })->values();
            }

            return response()->json([
                'success' => true,
                'data' => $emploi
            ]);

        } catch (\Exception $e) {
            Log::error('Erreur emploi du temps', ['message' => $e->getMessage()]);
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors du chargement de l\'emploi du temps'
            ], 500);
        }
    }

    /**
     * @OA\Get(
     *     path="/mobile/paiements",
     *     summary="Historique des paiements",
     *     description="Récupère l'historique des paiements de l'élève",
     *     operationId="paiements",
     *     tags={"Élève"},
     *     security={{"bearerAuth":{}}},
     *     @OA\Response(
     *         response=200,
     *         description="Paiements récupérés avec succès",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(
     *                 property="data",
     *                 type="object",
     *                 @OA\Property(
     *                     property="resume",
     *                     type="object",
     *                     @OA\Property(property="total_paye", type="number", example=150000),
     *                     @OA\Property(property="total_du", type="number", example=200000),
     *                     @OA\Property(property="solde", type="number", example=50000)
     *                 ),
     *                 @OA\Property(
     *                     property="historique",
     *                     type="array",
     *                     @OA\Items(
     *                         type="object",
     *                         @OA\Property(property="id", type="integer", example=1),
     *                         @OA\Property(property="date", type="string", example="2024-09-15"),
     *                         @OA\Property(property="libelle", type="string", example="Minerval 1er trimestre"),
     *                         @OA\Property(property="montant", type="number", example=50000),
     *                         @OA\Property(property="devise", type="string", example="CDF"),
     *                         @OA\Property(property="mode", type="string", example="mobile_money"),
     *                         @OA\Property(property="statut", type="string", example="payé"),
     *                         @OA\Property(property="reference", type="string", example="TRX123456")
     *                     )
     *                 )
     *             )
     *         )
     *     ),
     *     @OA\Response(
     *         response=401,
     *         description="Non authentifié"
     *     )
     * )
     */
    public function paiements(Request $request)
    {
        try {
            $eleve = $this->getAuthenticatedEleve($request);
            
            if (!$eleve) {
                return response()->json([
                    'success' => false,
                    'message' => 'Non authentifié'
                ], 401);
            }

            $paiements = Paiement::where('eleve_id', $eleve->id)
                ->with(['frais', 'devise'])
                ->orderBy('date_paiement', 'desc')
                ->get()
                ->map(function($p) {
                    return [
                        'id' => $p->id,
                        'date' => $p->date_paiement,
                        'libelle' => $p->frais->designation ?? 'Paiement',
                        'montant' => floatval($p->montant_paye),
                        'devise' => $p->devise->code ?? 'CDF',
                        'mode' => $p->mode_paiement,
                        'statut' => $p->statut,
                        'reference' => $p->numero_transaction,
                    ];
                });

            // Calcul des totaux
            $totalPaye = $paiements->sum('montant');
            
            // Calcul du total dû (à adapter selon votre logique)
            $totalDu = $this->calculerTotalDu($eleve->id);

            return response()->json([
                'success' => true,
                'data' => [
                    'resume' => [
                        'total_paye' => $totalPaye,
                        'total_du' => $totalDu,
                        'solde' => $totalDu - $totalPaye,
                    ],
                    'historique' => $paiements
                ]
            ]);

        } catch (\Exception $e) {
            Log::error('Erreur paiements', ['message' => $e->getMessage()]);
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors du chargement des paiements'
            ], 500);
        }
    }

    /**
     * @OA\Get(
     *     path="/mobile/absences",
     *     summary="Absences de l'élève",
     *     description="Récupère la liste des absences de l'élève",
     *     operationId="absences",
     *     tags={"Élève"},
     *     security={{"bearerAuth":{}}},
     *     @OA\Response(
     *         response=200,
     *         description="Absences récupérées avec succès",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(
     *                 property="data",
     *                 type="object",
     *                 @OA\Property(
     *                     property="liste",
     *                     type="array",
     *                     @OA\Items(
     *                         type="object",
     *                         @OA\Property(property="id", type="integer", example=1),
     *                         @OA\Property(property="date", type="string", example="2024-10-10"),
     *                         @OA\Property(property="matiere", type="string", example="Mathématiques"),
     *                         @OA\Property(property="periode", type="string", example="matin"),
     *                         @OA\Property(property="justifiee", type="boolean", example=false),
     *                         @OA\Property(property="motif", type="string", example=null)
     *                     )
     *                 ),
     *                 @OA\Property(
     *                     property="statistiques",
     *                     type="object",
     *                     @OA\Property(property="total", type="integer", example=2),
     *                     @OA\Property(property="justifiees", type="integer", example=1),
     *                     @OA\Property(property="non_justifiees", type="integer", example=1)
     *                 )
     *             )
     *         )
     *     ),
     *     @OA\Response(
     *         response=401,
     *         description="Non authentifié"
     *     )
     * )
     */
    public function absences(Request $request)
    {
        try {
            $eleve = $this->getAuthenticatedEleve($request);
            
            if (!$eleve) {
                return response()->json([
                    'success' => false,
                    'message' => 'Non authentifié'
                ], 401);
            }

            $absences = Absence::where('eleve_id', $eleve->id)
                ->with(['cours.matiere'])
                ->orderBy('date_absence', 'desc')
                ->limit(100)
                ->get()
                ->map(function($a) {
                    return [
                        'id' => $a->id,
                        'date' => $a->date_absence,
                        'matiere' => $a->cours->matiere->nom ?? 'Inconnue',
                        'periode' => $a->periode_journee,
                        'justifiee' => $a->justifiee ? true : false,
                        'motif' => $a->motif,
                        'cours_id' => $a->cours_id,
                    ];
                });

            $total = $absences->count();
            $justifiees = $absences->where('justifiee', true)->count();
            $nonJustifiees = $absences->where('justifiee', false)->count();

            return response()->json([
                'success' => true,
                'data' => [
                    'liste' => $absences,
                    'statistiques' => [
                        'total' => $total,
                        'justifiees' => $justifiees,
                        'non_justifiees' => $nonJustifiees,
                    ]
                ]
            ]);

        } catch (\Exception $e) {
            Log::error('Erreur absences', ['message' => $e->getMessage()]);
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors du chargement des absences'
            ], 500);
        }
    }

    /**
     * @OA\Get(
     *     path="/mobile/bulletins",
     *     summary="Bulletins de l'élève",
     *     description="Récupère la liste des bulletins de l'élève",
     *     operationId="bulletins",
     *     tags={"Élève"},
     *     security={{"bearerAuth":{}}},
     *     @OA\Response(
     *         response=200,
     *         description="Bulletins récupérés avec succès",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(
     *                 property="data",
     *                 type="array",
     *                 @OA\Items(
     *                     type="object",
     *                     @OA\Property(property="id", type="integer", example=1),
     *                     @OA\Property(property="numero", type="string", example="BULL-2024-001"),
     *                     @OA\Property(property="periode", type="string", example="P1"),
     *                     @OA\Property(property="date_edition", type="string", example="2024-10-20"),
     *                     @OA\Property(property="total_points", type="number", example=245),
     *                     @OA\Property(property="total_maxima", type="number", example=300),
     *                     @OA\Property(property="pourcentage", type="number", example=81.67),
     *                     @OA\Property(property="rang", type="integer", example=8),
     *                     @OA\Property(property="pdf_url", type="string", example="http://eecole.test/storage/bulletins/bull-2024-001.pdf")
     *                 )
     *             )
     *         )
     *     ),
     *     @OA\Response(
     *         response=401,
     *         description="Non authentifié"
     *     )
     * )
     */
    public function bulletins(Request $request)
    {
        try {
            $eleve = $this->getAuthenticatedEleve($request);
            
            if (!$eleve) {
                return response()->json([
                    'success' => false,
                    'message' => 'Non authentifié'
                ], 401);
            }

            $bulletins = Bulletin::where('eleve_id', $eleve->id)
                ->with(['periode'])
                ->orderBy('date_edition', 'desc')
                ->get()
                ->map(function($b) {
                    return [
                        'id' => $b->id,
                        'numero' => $b->numero_bulletin,
                        'periode' => $b->periode->periode ?? '',
                        'periode_id' => $b->periode_id,
                        'date_edition' => $b->date_edition,
                        'total_points' => floatval($b->total_points),
                        'total_maxima' => floatval($b->total_maxima),
                        'pourcentage' => floatval($b->pourcentage),
                        'rang' => $b->place_classe,
                        'statut' => $b->statut,
                        'pdf_url' => $b->chemin_fichier ? url('storage/' . $b->chemin_fichier) : null,
                    ];
                });

            return response()->json([
                'success' => true,
                'data' => $bulletins
            ]);

        } catch (\Exception $e) {
            Log::error('Erreur bulletins', ['message' => $e->getMessage()]);
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors du chargement des bulletins'
            ], 500);
        }
    }

    /**
     * @OA\Post(
     *     path="/mobile/change-password",
     *     summary="Changer le mot de passe",
     *     description="Permet à l'élève de changer son mot de passe",
     *     operationId="changePassword",
     *     tags={"Gestion du compte"},
     *     security={{"bearerAuth":{}}},
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"old_password","new_password","confirm_password"},
     *             @OA\Property(property="old_password", type="string", example="00000"),
     *             @OA\Property(property="new_password", type="string", example="nouveau123"),
     *             @OA\Property(property="confirm_password", type="string", example="nouveau123")
     *         )
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Mot de passe modifié avec succès",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="message", type="string", example="Mot de passe modifié avec succès")
     *         )
     *     ),
     *     @OA\Response(
     *         response=400,
     *         description="Données invalides",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=false),
     *             @OA\Property(property="message", type="string", example="Les mots de passe ne correspondent pas")
     *         )
     *     ),
     *     @OA\Response(
     *         response=401,
     *         description="Non authentifié"
     *     )
     * )
     */
    public function changePassword(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'old_password' => 'required|string',
                'new_password' => 'required|string|min:6',
                'confirm_password' => 'required|string|same:new_password'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Données invalides',
                    'errors' => $validator->errors()
                ], 400);
            }

            $utilisateur = $this->getUserFromToken($request);
            
            if (!$utilisateur) {
                return response()->json([
                    'success' => false,
                    'message' => 'Non authentifié'
                ], 401);
            }

            if (!Hash::check($request->old_password, $utilisateur->password_hash)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Ancien mot de passe incorrect'
                ], 400);
            }

            $utilisateur->password_hash = Hash::make($request->new_password);
            $utilisateur->save();

            Log::info('Mot de passe changé', ['user_id' => $utilisateur->id]);

            return response()->json([
                'success' => true,
                'message' => 'Mot de passe modifié avec succès'
            ]);

        } catch (\Exception $e) {
            Log::error('Erreur changement mot de passe', ['message' => $e->getMessage()]);
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors du changement de mot de passe'
            ], 500);
        }
    }

    /**
     * @OA\Post(
     *     path="/mobile/forgot-password",
     *     summary="Mot de passe oublié",
     *     description="Envoie un email de réinitialisation de mot de passe",
     *     operationId="forgotPassword",
     *     tags={"Gestion du compte"},
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             @OA\Property(property="email", type="string", example="jean.dupont@email.com"),
     *             @OA\Property(property="telephone", type="string", example="+243812345678")
     *         )
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Instructions envoyées",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="message", type="string", example="Instructions envoyées")
     *         )
     *     ),
     *     @OA\Response(
     *         response=404,
     *         description="Aucun compte trouvé",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=false),
     *             @OA\Property(property="message", type="string", example="Aucun compte trouvé")
     *         )
     *     )
     * )
     */
    public function forgotPassword(Request $request)
    {
        try {
            $email = $request->input('email');
            $telephone = $request->input('telephone');

            if (!$email && !$telephone) {
                return response()->json([
                    'success' => false,
                    'message' => 'Email ou téléphone requis'
                ], 400);
            }

            $utilisateur = Utilisateur::where('email', $email)
                ->orWhere('telephone', $telephone)
                ->first();

            if (!$utilisateur) {
                return response()->json([
                    'success' => false,
                    'message' => 'Aucun compte trouvé avec ces informations'
                ], 404);
            }

            // Générer un token de réinitialisation
            $resetToken = Str::random(60);
            $utilisateur->token_reset_password = $resetToken;
            $utilisateur->expiry_reset_password = now()->addHours(24);
            $utilisateur->save();

            // TODO: Envoyer l'email avec le token
            // Mail::to($utilisateur->email)->send(new ResetPasswordMail($resetToken));

            Log::info('Token de réinitialisation généré', ['user_id' => $utilisateur->id]);

            return response()->json([
                'success' => true,
                'message' => 'Instructions de réinitialisation envoyées',
                // 'reset_token' => $resetToken // À ne pas renvoyer en production
            ]);

        } catch (\Exception $e) {
            Log::error('Erreur forgot password', ['message' => $e->getMessage()]);
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la demande de réinitialisation'
            ], 500);
        }
    }

    /**
     * ==================== MÉTHODES PRIVÉES ====================
     */

    /**
     * Récupérer l'utilisateur authentifié à partir du token
     */
    private function getUserFromToken(Request $request)
    {
        $token = $request->bearerToken();
        
        if (!$token) {
            return null;
        }

        return Utilisateur::where('api_token', $token)
            ->where('actif', true)
            ->first();
    }

    /**
     * Récupérer l'élève authentifié avec ses relations
     */
    private function getAuthenticatedEleve(Request $request)
    {
        $utilisateur = $this->getUserFromToken($request);
        
        if (!$utilisateur || !$utilisateur->eleve_id) {
            return null;
        }

        return Eleve::with([
            'personne',
            'classe_actuelle',
            'inscription.etablissement'
        ])->find($utilisateur->eleve_id);
    }

    /**
     * Récupérer les parents d'un élève
     */
    private function getParents($eleveId)
    {
        return DB::table('parent_eleve as pe')
            ->join('parents as p', 'p.id', '=', 'pe.parent_id')
            ->join('inscriptions as i', 'i.id', '=', 'p.inscription_id')
            ->where('pe.eleve_id', $eleveId)
            ->select(
                'i.nom_complet_parent as nom',
                'i.telephone_parent as telephone',
                'i.email_parent as email',
                'i.lien_legal as lien',
                'i.profession_parent as profession'
            )
            ->get();
    }

    /**
     * Enregistrer le device de l'utilisateur
     */
    private function enregistrerDevice($userId, $deviceId)
    {
        // Implémentez votre logique d'enregistrement de device ici
        // Par exemple, dans une table 'user_devices'
        DB::table('user_devices')->updateOrInsert(
            ['user_id' => $userId, 'device_id' => $deviceId],
            ['last_used_at' => now()]
        );
    }

    /**
     * Obtenir le libellé du type d'évaluation
     */
    private function getTypeEvaluation($typeId)
    {
        $types = [
            1 => 'Interrogation',
            2 => 'Devoir',
            3 => 'Examen',
            4 => 'Test',
        ];

        return $types[$typeId] ?? 'Évaluation';
    }

    /**
     * Calculer le total dû par l'élève
     */
    private function calculerTotalDu($eleveId)
    {
        // À implémenter selon votre logique métier
        // Par exemple, somme des frais de l'année en cours
        return 200000; // Valeur par défaut
    }

    /**
     * Obtenir une couleur pour une matière
     */
    private function getMatiereCouleur($matiere)
    {
        $couleurs = [
            'math' => '#3454d1',
            'français' => '#0d9488',
            'anglais' => '#b45309',
            'physique' => '#7c3aed',
            'chimie' => '#c2410c',
            'histoire' => '#be123c',
            'géographie' => '#15803d',
            'philosophie' => '#6b21a8',
            'latin' => '#9d174d',
            'éducation' => '#1e3a8a',
        ];

        foreach ($couleurs as $key => $couleur) {
            if (stripos($matiere, $key) !== false) {
                return $couleur;
            }
        }

        return '#6c757d'; // Gris par défaut
    }
}