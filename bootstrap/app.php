<?php
/**
 * Bootstrap de la Aplicación — TuriGo
 *
 * Descripción:
 * Archivo de arranque principal de Laravel. Configura las rutas, el middleware
 * y el manejo de excepciones para la aplicación TuriGo.
 *
 * Responsabilidad:
 * - Configurar el enrutamiento web, API y consola.
 * - Registrar middleware global (Sanctum) y alias (role).
 * - Forzar respuestas JSON para todas las peticiones a rutas api/*.
 *
 * Middleware registrado:
 * - EnsureFrontendRequestsAreStateful (Sanctum) → Sesiones API.
 * - CheckRole (alias 'role') → Verificación de rol de usuario.
 *
 * Excepciones:
 * - Todas las rutas api/* devuelven JSON automáticamente.
 */

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->api(prepend: [
            \Laravel\Sanctum\Http\Middleware\EnsureFrontendRequestsAreStateful::class,
        ]);

        $middleware->alias([
            'role' => \App\Http\Middleware\CheckRole::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*'),
        );
    })->create();
