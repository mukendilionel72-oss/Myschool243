<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Role;

class CheckRole
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @param  string  ...$roles
     * @return mixed
     */
    public function handle(Request $request, Closure $next, ...$roles)
    {
        // Vérifier si l'utilisateur est connecté
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $user = Auth::user();
        
        // SUPER ADMIN peut tout faire
        $superAdmin = Role::where('code_role', 'SUPER_ADMIN')->first();
        if ($superAdmin && $user->role_id == $superAdmin->id) {
            return $next($request);
        }
        
        // Récupérer le code_role de l'utilisateur
        $userRoleCode = $user->role->code_role ?? null;
        
        // Si l'utilisateur n'a pas de rôle, accès refusé
        if (!$userRoleCode) {
            abort(403, 'Accès non autorisé - Aucun rôle assigné.');
        }
        
        // Vérifier si l'utilisateur a l'un des rôles autorisés
        foreach ($roles as $roleKey) {
            // Mapper les clés de route vers les code_role réels
            $allowedCodes = match($roleKey) {
                'eleve' => ['ELEVE'],
                'enseignant' => ['ENSEIGNANT'],
                'parent' => ['PARENT'],
                'admin' => ['ADMIN_ECOLE'],                 // 👈 Correction ici
                'direction' => ['DIRECTION'],
                'secretaire' => ['SECRETAIRE'],
                'comptable' => ['COMPTABLE'],
                'censeur' => ['CENSEUR'],
                'prefet' => ['PREFET'],
                'bibliothecaire' => ['BIBLIOTHECAIRE'],
                'administration' => [
                    'ADMIN_ECOLE',
                    'DIRECTION',
                    'SECRETAIRE',
                    'COMPTABLE',
                    'CENSEUR',
                    'PREFET',
                    'BIBLIOTHECAIRE'
                ],
                default => [strtoupper($roleKey)]
            };
            
            // Vérifier si le code_role de l'utilisateur est dans les codes autorisés
            if (in_array($userRoleCode, $allowedCodes)) {
                return $next($request);
            }
        }

        // Accès non autorisé
        abort(403, 'Accès non autorisé - Vous n\'avez pas les permissions nécessaires.');
    }
}