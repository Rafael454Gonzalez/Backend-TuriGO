<?php

/**
 * ===========================================================
 * Archivo: CheckRole.php
 * ===========================================================
 *
 * Descripción:
 * Middleware de autorización que verifica el rol del usuario.
 *
 * Responsabilidad:
 * Restringir el acceso a rutas específicas según el rol
 * del usuario autenticado (ej: solo admin).
 *
 * Uso en rutas:
 * Route::middleware('role:admin')->group(...)
 *
 * Visible para el usuario:
 * No. Es middleware interno.
 */

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    public function handle(Request $request, Closure $next, string $role): Response
    {
        if (!$request->user() || $request->user()->rol !== $role) {
            return response()->json([
                'success' => false,
                'message' => 'No autorizado. Se requiere rol: ' . $role,
            ], 403);
        }

        return $next($request);
    }
}
