<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class CheckActiveUser
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle($request, Closure $next)
    {
        $user = Auth::user();
        
        // Si l'utilisateur est connecté et que son compte est désactivé
        if ($user && !$user->actif) {
            Log::warning('⛔ [MIDDLEWARE] Compte désactivé - Déconnexion forcée', [
                'user_id' => $user->id,
                'username' => $user->username,
                'url' => $request->fullUrl(),
                'ip' => $request->ip(),
                'user_agent' => $request->userAgent()
            ]);
            
            // Déconnecter l'utilisateur
            Auth::logout();
            
            // Invalider la session
            $request->session()->invalidate();
            $request->session()->regenerateToken();
            
            // Supprimer la session de la base de données
            if ($request->session()->getId()) {
                DB::table('sessions')->where('id', $request->session()->getId())->delete();
            }
            
            // Rediriger vers login avec message d'erreur
            return redirect()->route('login')->withErrors([
                'username' => 'Votre compte a été désactivé. Veuillez contacter l\'administrateur.'
            ]);
        }
        
        return $next($request);
    }
}