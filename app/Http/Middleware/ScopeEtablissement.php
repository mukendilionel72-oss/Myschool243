<?php
// app/Http/Middleware/ScopeEtablissement.php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\View;

class ScopeEtablissement
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next)
    {
        if (Auth::check()) {
            $user = Auth::user();
            $etablissementId = $this->getUserEtablissementId($user);
            
            // Stocker en session
            session(['etablissement_id' => $etablissementId]);
            
            // Partager avec toutes les vues
            View::share('currentEtablissementId', $etablissementId);
        }
        
        return $next($request);
    }
    
    /**
     * Déterminer l'ID de l'établissement de l'utilisateur
     */
    private function getUserEtablissementId($user)
    {
        // Super admin peut choisir l'établissement via session
        if ($user->role && $user->role->code === 'super_admin') {
            return session('selected_etablissement_id', 1);
        }
        
        // Récupérer via les relations
        if ($user->personne) {
            return $user->personne->etablissement_id;
        }
        
        if ($user->enseignant) {
            return $user->enseignant->etablissement_id;
        }
        
        if ($user->eleve && $user->eleve->inscription) {
            return $user->eleve->inscription->etablissement_id;
        }
        
        if ($user->parent && $user->parent->inscription) {
            return $user->parent->inscription->etablissement_id;
        }
        
        // Fallback
        return 1;
    }
}