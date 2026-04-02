<?php

namespace App\Http\Controllers;

use App\Models\Utilisateur;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;

class LoginController extends Controller
{
    // =========================================================================
    // AFFICHAGE DES FORMULAIRES
    // =========================================================================

    /**
     * Affiche le formulaire de connexion
     */
    public function showLoginForm()
    {
        // Vérifier si l'utilisateur est déjà connecté
        if (Auth::check()) {
            return redirect('/accueil')->with('info', 'Vous êtes déjà connecté.');
        }
        
        return view('login-base');
    }

    // =========================================================================
    // TRAITEMENT DE LA CONNEXION
    // =========================================================================

    public function login(Request $request)
    {
        // 📍 LOG 1 - REQUÊTE BRUTE
        Log::info('🔍 [LOGIN] ÉTAPE 1 - REQUÊTE REÇUE', [
            'method' => $request->method(),
            'url' => $request->fullUrl(),
            'has_username' => $request->has('username'),
            'has_password' => $request->has('password'),
            'ip' => $request->ip()
        ]);

        // Limitation des tentatives de connexion
        if ($this->hasTooManyLoginAttempts($request)) {
            $seconds = $this->availableIn($request);
            Log::warning('⏰ [LOGIN] TROP DE TENTATIVES', [
                'username' => $request->username,
                'ip' => $request->ip(),
                'seconds' => $seconds
            ]);
            
            // ✅ CORRECTION: Utilisation de redirect()->route() au lieu de back()
            return redirect()->route('login')
                ->withErrors([
                    'username' => 'Trop de tentatives. Réessayez dans ' . $seconds . ' secondes.'
                ])
                ->withInput($request->except('password'));
        }

        $this->incrementLoginAttempts($request);

        // Validation des données
        $validated = $request->validate([
            'username' => 'required|string',
            'password' => 'required|string'
        ], [
            'username.required' => 'Le nom d\'utilisateur est obligatoire.',
            'password.required' => 'Le mot de passe est obligatoire.'
        ]);

        Log::info('🔍 [LOGIN] ÉTAPE 2 - VALIDATION OK', [
            'username' => $validated['username']
        ]);

        try {
            // RECHERCHE DE L'UTILISATEUR
            $utilisateur = Utilisateur::where('username', $validated['username'])->first();

            Log::info('🔍 [LOGIN] ÉTAPE 3 - RECHERCHE UTILISATEUR', [
                'username' => $validated['username'],
                'trouve' => $utilisateur ? 'OUI' : 'NON',
                'user_id' => $utilisateur?->id,
                'user_actif' => $utilisateur?->actif,
                'user_actif_type' => gettype($utilisateur?->actif)
            ]);

            if (!$utilisateur) {
                Log::warning('❌ [LOGIN] UTILISATEUR NON TROUVÉ', ['username' => $validated['username']]);
                
                // ✅ CORRECTION: Utilisation de redirect()->route() au lieu de back()
                return redirect()->route('login')
                    ->withErrors([
                        'username' => 'Identifiants incorrects.'
                    ])
                    ->withInput($request->except('password'));
            }

            // =============================================================
            // ✅ VÉRIFICATION RENFORCÉE DU STATUT ACTIF
            // =============================================================
            
            // Convertir en booléen pour être sûr (0, false, null = désactivé)
            $estActif = (bool) $utilisateur->actif;
            
            Log::info('🔍 [LOGIN] VÉRIFICATION STATUT ACTIF', [
                'username' => $utilisateur->username,
                'user_id' => $utilisateur->id,
                'actif_raw' => $utilisateur->actif,
                'actif_cast' => $estActif,
                'actif_type' => gettype($utilisateur->actif)
            ]);
            
            // Blocage si le compte n'est pas actif
            if (!$estActif) {
                Log::warning('⛔ [LOGIN] TENTATIVE DE CONNEXION SUR COMPTE DÉSACTIVÉ', [
                    'username' => $utilisateur->username,
                    'user_id' => $utilisateur->id,
                    'actif_value' => $utilisateur->actif,
                    'ip' => $request->ip(),
                    'user_agent' => $request->userAgent()
                ]);
                
                // 🔴 NETTOYAGE COMPLET EN CAS DE TENTATIVE FRAUDULEUSE
                // 1. Supprimer toutes les sessions existantes de cet utilisateur
                DB::table('sessions')->where('user_id', $utilisateur->id)->delete();
                
                // 2. Déconnecter si déjà connecté ailleurs
                if (Auth::check() && Auth::id() === $utilisateur->id) {
                    Auth::logout();
                }
                
                // 3. Réinitialiser le token API s'il existe
                if ($utilisateur->api_token) {
                    $utilisateur->api_token = null;
                    $utilisateur->save();
                }
                
                // 4. Réinitialiser les tentatives de connexion pour cet utilisateur
                $this->clearLoginAttempts($request);
                
                // ✅ CORRECTION: Utilisation de redirect()->route() au lieu de back()
                return redirect()->route('login')
                    ->withErrors([
                        'username' => 'Votre compte est désactivé. Veuillez contacter l\'administrateur.'
                    ])
                    ->withInput($request->except('password'));
            }

            // VÉRIFICATION DU MOT DE PASSE
            $passwordValid = false;
            
            Log::info('🔍 [LOGIN] ÉTAPE 4 - VÉRIFICATION MOT DE PASSE', [
                'username' => $utilisateur->username,
                'password_hash_type' => Hash::needsRehash($utilisateur->password_hash) ? 'ancien (texte brut)' : 'hashé'
            ]);
            
            if (Hash::needsRehash($utilisateur->password_hash)) {
                // Mot de passe en texte brut (ancien système)
                $passwordValid = ($utilisateur->password_hash === $validated['password']);
                if ($passwordValid) {
                    // Hasher le mot de passe pour la prochaine fois
                    $utilisateur->password_hash = Hash::make($validated['password']);
                    $utilisateur->save();
                    Log::info('✅ [LOGIN] MOT DE PASSE REHASHÉ', ['username' => $utilisateur->username]);
                }
            } else {
                // Mot de passe déjà hashé
                $passwordValid = Hash::check($validated['password'], $utilisateur->password_hash);
            }

            Log::info('🔍 [LOGIN] ÉTAPE 5 - RÉSULTAT MOT DE PASSE', [
                'username' => $utilisateur->username,
                'valide' => $passwordValid ? 'OUI' : 'NON'
            ]);

            if (!$passwordValid) {
                Log::warning('❌ [LOGIN] MOT DE PASSE INCORRECT', ['username' => $validated['username']]);
                
                // ✅ CORRECTION: Utilisation de redirect()->route() au lieu de back()
                return redirect()->route('login')
                    ->withErrors([
                        'username' => 'Le mot de passe est incorrect.'
                    ])
                    ->withInput($request->except('password'));
            }

            // =============================================================
            // ✅ CONNEXION RÉUSSIE
            // =============================================================
            
            Log::info('✅ [LOGIN] ÉTAPE 6 - AUTH RÉUSSIE', [
                'username' => $utilisateur->username,
                'user_id' => $utilisateur->id,
                'actif_status' => $estActif ? 'ACTIF' : 'DÉSACTIVÉ'
            ]);

            // Connexion avec Laravel Auth
            Auth::login($utilisateur, $request->boolean('remember'));

            Log::info('🔍 [LOGIN] ÉTAPE 7 - Auth::login() EXÉCUTÉ', [
                'username' => $utilisateur->username,
                'auth_check_after' => Auth::check() ? 'OK' : 'ECHEC'
            ]);

            // Régénérer la session pour sécurité
            $request->session()->regenerate();

            Log::info('🔍 [LOGIN] ÉTAPE 8 - SESSION RÉGÉNÉRÉE', [
                'session_id' => session()->getId()
            ]);

            // Mettre à jour la dernière connexion
            $this->updateLastConnection($utilisateur, $request);

            // Journaliser la connexion
            $this->logUserConnection($utilisateur, $request);

            // Réinitialiser le limiteur
            $this->clearLoginAttempts($request);

            // Récupérer le rôle pour le log final
            $roleCode = $utilisateur->role->code_role ?? 'inconnu';
            
            Log::info('🚀 [LOGIN] ÉTAPE 9 - REDIRECTION VERS ACCUEIL', [
                'username' => $utilisateur->username,
                'user_id' => $utilisateur->id,
                'role' => $roleCode,
                'redirect_url' => '/accueil'
            ]);

            // ✅ REDIRECTION DIRECTE VERS L'ACCUEIL
            return redirect('/accueil');

        } catch (\Exception $e) {
            Log::error('❌ [LOGIN] ERREUR EXCEPTION: ' . $e->getMessage(), [
                'username' => $request->username,
                'ip' => $request->ip(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => $e->getTraceAsString()
            ]);
            
            // ✅ CORRECTION: Utilisation de redirect()->route() au lieu de back()
            return redirect()->route('login')
                ->withErrors([
                    'username' => 'Une erreur technique est survenue. Veuillez réessayer.'
                ])
                ->withInput($request->except('password'));
        }
    }

    // =========================================================================
    // MÉTHODES DE RATE LIMITING
    // =========================================================================

    protected function hasTooManyLoginAttempts(Request $request)
    {
        $key = $this->throttleKey($request);
        return Cache::get($key, 0) >= 5;
    }

    protected function incrementLoginAttempts(Request $request)
    {
        $key = $this->throttleKey($request);
        $attempts = Cache::get($key, 0) + 1;
        Cache::put($key, $attempts, 60);
        
        if ($attempts === 1) {
            Cache::put($key . ':timer', now()->timestamp, 60);
        }
    }

    protected function availableIn(Request $request)
    {
        $key = $this->throttleKey($request);
        $attempts = Cache::get($key, 0);
        
        if ($attempts >= 5) {
            $lastAttempt = Cache::get($key . ':timer', now()->timestamp);
            $remaining = 60 - (now()->timestamp - $lastAttempt);
            return max(1, $remaining);
        }
        
        return 0;
    }

    protected function clearLoginAttempts(Request $request)
    {
        $key = $this->throttleKey($request);
        Cache::forget($key);
        Cache::forget($key . ':timer');
    }

    protected function throttleKey(Request $request)
    {
        return 'login_attempts:' . md5($request->username . '|' . $request->ip());
    }

    // =========================================================================
    // JOURNALISATION ET MISE À JOUR
    // =========================================================================

    private function logUserConnection($utilisateur, $request)
    {
        if (Schema::hasTable('connexion_logs')) {
            try {
                DB::table('connexion_logs')->insert([
                    'utilisateur_id' => $utilisateur->id,
                    'username' => $utilisateur->username,
                    'ip_address' => $request->ip(),
                    'user_agent' => $request->userAgent(),
                    'login_at' => now(),
                    'created_at' => now(),
                ]);
                Log::debug('✅ Connexion journalisée', ['username' => $utilisateur->username]);
            } catch (\Exception $e) {
                Log::error('❌ Erreur journalisation: ' . $e->getMessage());
            }
        }
    }

    private function updateLastConnection($utilisateur, $request)
    {
        try {
            $utilisateur->last_login_at = now();
            $utilisateur->last_login_device = $request->userAgent();
            $utilisateur->derniere_connexion = now();
            $utilisateur->save();
            Log::debug('✅ Dernière connexion mise à jour', ['username' => $utilisateur->username]);
        } catch (\Exception $e) {
            Log::error('❌ Erreur update connexion: ' . $e->getMessage());
        }
    }

    // =========================================================================
    // DÉCONNEXION
    // =========================================================================

    public function logout(Request $request)
    {
        $username = Auth::user()?->username ?? 'utilisateur';
        
        Log::info('🚪 Déconnexion', ['username' => $username]);
        
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        
        return redirect('/login')->with([
            'success' => 'Vous avez été déconnecté avec succès. À bientôt !'
        ]);
    }
}