<?php

/**
 * ===========================================================
 * Archivo: ProfileController.php
 * ===========================================================
 *
 * Descripción:
 * Controlador para la gestión del perfil del usuario autenticado.
 *
 * Responsabilidad:
 * Permitir al usuario consultar y actualizar sus datos personales
 * como nombres, usuario, teléfono, ubicación y foto.
 *
 * Endpoints:
 * - GET  /api/auth/perfil -> Obtiene datos del perfil
 * - PUT  /api/auth/perfil -> Actualiza datos del perfil
 *
 * Uso en la aplicación:
 * Consumido por la pantalla Perfil del frontend móvil.
 *
 * Visible para el usuario:
 * Sí.
 */

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Resources\Auth\UserResource;
use App\Services\Auth\AuthService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ProfileController extends Controller
{
    public function __construct(
        private readonly AuthService $authService
    ) {}

    public function show(Request $request): JsonResponse
    {
        return $this->success(
            new UserResource($request->user())
        );
    }

    public function update(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'nombres' => 'sometimes|string|max:255',
            'usuario' => 'sometimes|string|max:50|unique:users,usuario,' . $request->user()->id,
            'telefono' => 'sometimes|string|max:20',
            'latitud' => 'sometimes|numeric',
            'longitud' => 'sometimes|numeric',
            'ubicacion' => 'sometimes|string|max:255',
            'foto' => 'sometimes|string|max:255',
        ]);

        $user = $this->authService->updateProfile($request->user(), $validated);

        return $this->success(
            new UserResource($user),
            'Perfil actualizado exitosamente'
        );
    }
}
