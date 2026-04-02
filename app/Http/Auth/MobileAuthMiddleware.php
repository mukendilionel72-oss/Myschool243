<?php

namespace App\Http\Middleware;

use Closure;
use App\Models\Utilisateur;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class MobileAuthMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle(Request $request, Closure $next)
    {
        try {
            // Récupérer le token du header Authorization
            $token = $request->bearerToken();
            
            if (!$token) {
                Log::warning('MobileAuth: Token manquant', [
                    'ip' => $request->ip(),
                    'url' => $request->fullUrl()
                ]);
                
                return response()->json([
                    'success' => false,
                    'message' => 'Token d\'authentification manquant'
                ], 401);
            }

            // Rechercher l'utilisateur avec ce token
            $utilisateur = Utilisateur::where('api_token', $token)
                ->where('actif', true)
                ->first();

            if (!$utilisateur) {
                Log::warning('MobileAuth: Token invalide', [
                    'token' => substr($token, 0, 20) . '...',
                    'ip' => $request->ip()
                ]);
                
                return response()->json([
                    'success' => false,
                    'message' => 'Token invalide ou expiré'
                ], 401);
            }

            // Vérifier si le token n'est pas trop vieux (optionnel)
            // Si vous voulez une expiration après 24h
            if ($utilisateur->derniere_connexion) {
                $expiration = now()->subHours(24);
                if ($utilisateur->derniere_connexion < $expiration) {
                    // Token expiré, on le supprime
                    $utilisateur->api_token = null;
                    $utilisateur->save();
                    
                    return response()->json([
                        'success' => false,
                        'message' => 'Session expirée. Veuillez vous reconnecter.'
                    ], 401);
                }
            }

            // Mettre à jour la dernière activité (optionnel)
            $utilisateur->derniere_activite = now();
            $utilisateur->save();

            // Ajouter l'utilisateur à la requête pour une utilisation ultérieure
            $request->merge(['auth_user' => $utilisateur]);
            $request->setUserResolver(function () use ($utilisateur) {
                return $utilisateur;
            });

            Log::info('MobileAuth: Accès autorisé', [
                'user_id' => $utilisateur->id,
                'username' => $utilisateur->username,
                'url' => $request->fullUrl()
            ]);

            return $next($request);

        } catch (\Exception $e) {
            Log::error('MobileAuth: Erreur', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Erreur d\'authentification'
            ], 500);
        }
    }
}