<?php

/**
 * ===========================================================
 * Archivo: LoginController.php
 * ===========================================================
 *
 * Descripción:
 * Controlador que maneja la autenticación de usuarios mediante
 * correo electrónico y contraseña.
 *
 * Responsabilidad:
 * Validar credenciales del usuario e iniciar sesión generando
 * un token de acceso Sanctum, o cerrar la sesión eliminando
 * el token activo.
 *
 * Endpoints:
 * - POST /api/auth/login  -> Inicia sesión
 * - POST /api/auth/logout -> Cierra sesión (requiere auth)
 *
 * Modelo:
 * - App\Models\User
 *
 * Uso en la aplicación:
 * Este controlador es utilizado por la pantalla Iniciar Sesión
 * del frontend móvil para autenticar al usuario.
 *
 * Visible para el usuario:
 * Sí. Es la puerta de entrada a la aplicación.
 */

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Http\Resources\Auth\UserResource;
use App\Services\Auth\AuthService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class LoginController extends Controller
{
    public function __construct(
        private readonly AuthService $authService
    ) {}

    public function login(LoginRequest $request): JsonResponse
    {
        try {
            $result = $this->authService->login(
                $request->input('correo'),
                $request->input('password')
            );

            return $this->success([
                'user' => new UserResource($result['user']),
                'token' => $result['token'],
            ], 'Inicio de sesión exitoso');
        } catch (ValidationException $e) {
            return $this->error(
                'Credenciales incorrectas',
                401,
                $e->errors()
            );
        }
    }

    public function logout(Request $request): JsonResponse
    {
        $this->authService->logout($request->user());
        return $this->success(null, 'Sesión cerrada exitosamente');
    }
}
