<?php

namespace App\Http;

use App\Http\Middleware\ChargementPages;
use App\Http\Middleware\CheckRole;
use App\Http\Middleware\CheckPermission;
use App\Http\Middleware\CheckActiveUser; // 👈 AJOUT DE L'IMPORT
use App\Http\Middleware\ScopeEtablissement;
use App\Http\Middleware\SetLocale;
use Illuminate\Auth\Middleware\Authenticate;
use Illuminate\Auth\Middleware\RedirectIfAuthenticated;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Kernel as HttpKernel;
use Illuminate\Routing\Middleware\ValidateSignature;

class Kernel extends HttpKernel
{
    /**
     * Middleware appliqué à TOUTES les requêtes
     */
    protected $middleware = [
        \Illuminate\Http\Middleware\HandleCors::class,           // Gestion CORS
        \Illuminate\Foundation\Http\Middleware\ValidatePostSize::class, // Taille max POST
        \Illuminate\Foundation\Http\Middleware\ConvertEmptyStringsToNull::class, // Vide → null
    ];

    /**
     * Groupes de middleware (web + api)
     */
    protected $middlewareGroups = [
        // Routes web (interface navigateur)
        'web' => [
            EncryptCookies::class,                               // Chiffre les cookies
            \Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse::class,
            \Illuminate\Session\Middleware\StartSession::class,  // Démarre session
            \Illuminate\View\Middleware\ShareErrorsFromSession::class, // Erreurs dans vues
            \App\Http\Middleware\VerifyCsrfToken::class,         // Protection CSRF
            \Illuminate\Routing\Middleware\SubstituteBindings::class, // Injection modèles
            ChargementPages::class,                              // Charge données établissement
            SetLocale::class,
            ScopeEtablissement::class,
        ],

        // Routes API (applications mobiles)
        'api' => [
            'throttle:api',                                       // Limite de requêtes
            \Illuminate\Routing\Middleware\SubstituteBindings::class,
        ],
    ];

    /**
     * Alias des middlewares (pour les routes)
     */
    protected $middlewareAliases = [
        // Authentification
        'auth' => Authenticate::class,                            // Vérifie connexion
        'auth.basic' => \Illuminate\Auth\Middleware\AuthenticateWithBasicAuth::class,
        'auth.session' => \Illuminate\Session\Middleware\AuthenticateSession::class,
        'guest' => RedirectIfAuthenticated::class,                // Redirige si connecté
        
        // Autorisations
        'can' => \Illuminate\Auth\Middleware\Authorize::class,   // Vérifie permissions
        'permission' => CheckPermission::class,                  // Vérifie les permissions
        'role' => CheckRole::class,                              // ✅ Gestion des rôles
        'active' => CheckActiveUser::class,                      // 👈 NOUVEAU : Vérifie compte actif
        
        // Sécurité
        'signed' => ValidateSignature::class,                     // URLs signées
        'throttle' => \Illuminate\Routing\Middleware\ThrottleRequests::class, // Rate limiting
        'verified' => \Illuminate\Auth\Middleware\EnsureEmailIsVerified::class,
        'password.confirm' => \Illuminate\Auth\Middleware\RequirePassword::class,
        
        // Cache
        'cache.headers' => \Illuminate\Http\Middleware\SetCacheHeaders::class,
        
        // Middlewares personnalisés
        'auth.mobile' => \App\Http\Middleware\MobileAuthMiddleware::class, // Auth mobile
        'ChargementP' => ChargementPages::class,                   // Données établissement
    ];
}