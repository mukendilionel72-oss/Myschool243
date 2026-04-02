<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // ✅ AJOUTEZ CES LIGNES pour exclure les routes mobile du CSRF
        $middleware->validateCsrfTokens(except: [
            'mobile/*',
            'mobile/login',
        ]);
        
        // ✅ Si vous voulez enregistrer votre middleware auth.mobile
        $middleware->alias([
            'auth.mobile' => \App\Http\Middleware\MobileAuthMiddleware::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();