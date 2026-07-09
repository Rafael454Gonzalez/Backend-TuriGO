<?php

/**
 * ===========================================================
 * Archivo: RegisterController.php
 * ===========================================================
 *
 * Descripción:
 * Controlador que maneja el registro de nuevos usuarios.
 *
 * Responsabilidad:
 * Crear una cuenta nueva con validación de datos, verificar
 * unicidad de correo y usuario, y devolver token de acceso.
 *
 * Endpoints:
 * - POST /api/auth/register -> Registra un nuevo usuario
 *
 * Modelo:
 * - App\Models\User
 *
 * Validaciones:
 * - nombres: requerido, string, max 255
 * - usuario: requerido, único, alpha_dash
 * - correo: requerido, email, único
 * - password: mínimo 9 caracteres, mayúscula, minúscula, número
 *
 * Uso en la aplicación:
 * Consumido por la pantalla Registro del frontend móvil.
 */

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\RegisterRequest;
use App\Http\Resources\Auth\UserResource;
use App\Services\Auth\AuthService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class RegisterController extends Controller
{
    public function __construct(
        private readonly AuthService $authService
    ) {}

    public function register(RegisterRequest $request): JsonResponse
    {
        $user = $this->authService->register($request->validated());

        $token = $user->createToken('auth-token')->plainTextToken;

        return $this->success([
            'user' => new UserResource($user),
            'token' => $token,
        ], 'Registro exitoso', 201);
    }

    public function checkEmail(Request $request): JsonResponse
    {
        $request->validate(['correo' => 'required|email']);
        $disponible = $this->authService->checkEmailUniqueness($request->correo);
        return $this->success(['disponible' => $disponible]);
    }

    public function checkUsername(Request $request): JsonResponse
    {
        $request->validate(['usuario' => 'required|string']);
        $disponible = $this->authService->checkUsernameUniqueness($request->usuario);
        return $this->success(['disponible' => $disponible]);
    }
}
