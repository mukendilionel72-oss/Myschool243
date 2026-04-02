<?php
// app/Http/Middleware/CheckPermission.php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Spatie\Permission\Exceptions\PermissionDoesNotExist;
use App\Models\Permission;

class CheckPermission
{
    public function handle(Request $request, Closure $next, $permission)
    {
        // Si non connecté -> redirection vers login
        if (!Auth::check()) {
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Veuillez vous connecter pour accéder à cette ressource.'
                ], 401);
            }
            return redirect()->route('login')
                ->with('error', 'Veuillez vous connecter pour continuer.');
        }

        /** @var \App\Models\Utilisateur $user */
        $user = Auth::user();

        // SUPER ADMIN peut tout faire
        if ($user->estSuperAdmin()) {
            return $next($request);
        }

        // Gestion des permissions multiples avec "OU"
        $permissions = explode('|', $permission);
        
        foreach ($permissions as $perm) {
            $perm = trim($perm);
            
            try {
                if ($user->hasPermissionTo($perm)) {
                    return $next($request);
                }
            } catch (PermissionDoesNotExist $e) {
                Log::warning("Permission non trouvée dans la base", [
                    'permission' => $perm,
                    'user_id' => $user->id,
                    'user_email' => $user->email
                ]);
                continue;
            }
        }

        // ✅ RÉCUPÉRER LA DESCRIPTION DE LA PERMISSION
        $permissionNames = explode('|', $permission);
        $permissionDescriptions = [];
        
        foreach ($permissionNames as $permName) {
            $permName = trim($permName);
            $permissionModel = Permission::where('name', $permName)->first();
            
            if ($permissionModel && $permissionModel->description) {
                $permissionDescriptions[] = $permissionModel->description;
            } else {
                $formatted = ucfirst(str_replace(['-', '_'], ' ', $permName));
                $permissionDescriptions[] = $formatted;
            }
        }

        // ✅ SI C'EST UNE REQUÊTE AJAX/JSON -> RENVOYER JSON
        if ($request->ajax() || $request->wantsJson() || $request->expectsJson()) {
            return response()->json([
                'success' => false,
                'permission_denied' => true,
                'message' => 'Accès refusé',
                'permission_names' => $permissionNames,
                'permission_descriptions' => $permissionDescriptions
            ], 403);
        }

        // ✅ SI C'EST UNE REQUÊTE NORMALE -> REDIRIGER VERS LA PAGE PRÉCÉDENTE AVEC SESSION
        return redirect()->back()->with([
            'permission_denied' => true,
            'permission_names' => $permissionNames,
            'permission_descriptions' => $permissionDescriptions
        ]);
    }
}