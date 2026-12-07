<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__ . '/../routes/web.php',
        commands: __DIR__ . '/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {

        // ── Alias personnalisés ──────────────────────────────────────
        $middleware->alias([
            'admin.auth' => \App\Http\Middleware\AdminAuth::class,
            'role' => \App\Http\Middleware\RoleMiddleware::class,
            'permission' => \App\Http\Middleware\PermissionMiddleware::class,
        ]);

        // ── En-têtes de sécurité sur toutes les réponses web ────────
        $middleware->web(append: [
            \App\Http\Middleware\ForceHttps::class,     // Forcer HTTPS en production
            \App\Http\Middleware\SecurityHeaders::class,
            \App\Http\Middleware\TrackVisitor::class,   // Tracker les visites
        ]);

        // ── Faire confiance aux proxies (load balancer, Nginx, CDN) ─
        // Nécessaire pour que HTTPS et l'IP cliente soient détectés correctement
        $middleware->trustProxies(at: '*');

        // ── Niveau de confiance CSRF : SameSite strict + referer ────
        $middleware->validateCsrfTokens();
    })
    ->withExceptions(function (Exceptions $exceptions): void {

        $exceptions->render(function (\Throwable $exception, Request $request) {
            // Validation errors, logins and ready-made responses must keep Laravel's own
            // handling (back to the form with the messages), never the generic 500 page.
            if ($exception instanceof \Illuminate\Validation\ValidationException
                || $exception instanceof \Illuminate\Auth\AuthenticationException
                || $exception instanceof \Illuminate\Http\Exceptions\HttpResponseException) {
                return null;
            }

            if (app()->environment('production') && ! $request->expectsJson() && ! $exception instanceof HttpExceptionInterface) {
                return response()->view('errors.500', [], 500);
            }

            return null;
        });

        // Réponse JSON pour les routes API uniquement
        $exceptions->shouldRenderJsonWhen(
            fn(Request $request) => $request->is('api/*') || $request->expectsJson(),
        );

        // En production : masquer les détails des erreurs 500
        $exceptions->renderable(function (\Throwable $e, Request $request) {
            if (app()->environment('production') && !$request->expectsJson()) {
                if ($e instanceof \Symfony\Component\HttpKernel\Exception\HttpException) {
                    $status = $e->getStatusCode();
                    // 404 et 403 ont leur propre template Blade si présent
                    return null; // laisse Laravel gérer
                }
            }
            return null;
        });
    })->create();
