<?php

/**
 * ===========================================================
 * Archivo: AuthService.php
 * ===========================================================
 *
 * Descripción:
 * Servicio encargado de la lógica de autenticación de usuarios.
 * Proporciona métodos para registro, inicio de sesión, cierre
 * de sesión, verificación de unicidad de correo/usuario y
 * actualización de perfil.
 *
 * Responsabilidad:
 * Gestionar las operaciones de autenticación y perfil de usuario,
 * actuando como capa intermedia entre los controladores de autenticación
 * y el modelo User. Centraliza las reglas de negocio relacionadas
 * con la creación y validación de credenciales.
 *
 * Relación con otros archivos:
 * - Modelos: App\Models\User
 * - Controladores: Auth\RegisterController, Auth\LoginController, Auth\ProfileController
 * - Otros: Illuminate\Support\Facades\Hash, Illuminate\Validation\ValidationException
 *
 * Visible para el usuario:
 * No. Este servicio es interno y solo es utilizado por los controladores
 * de autenticación del backend.
 */

namespace App\Services\Auth;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthService
{
    public function register(array $data): User
    {
        $user = User::create([
            'nombres' => $data['nombres'],
            'usuario' => $data['usuario'],
            'correo' => $data['correo'],
            'password' => $data['password'],
            'telefono' => $data['telefono'] ?? null,
            'rol' => 'usuario',
            'latitud' => $data['latitud'] ?? null,
            'longitud' => $data['longitud'] ?? null,
            'ubicacion' => $data['ubicacion'] ?? null,
            'fecha_registro' => now(),
        ]);

        return $user;
    }

    public function login(string $correo, string $password): array
    {
        $user = User::where('correo', $correo)->first();

        if (!$user || !Hash::check($password, $user->password)) {
            throw ValidationException::withMessages([
                'correo' => ['Las credenciales proporcionadas son incorrectas.'],
            ]);
        }

        $token = $user->createToken('auth-token')->plainTextToken;

        return [
            'user' => $user,
            'token' => $token,
        ];
    }

    public function logout(User $user): void
    {
        $user->currentAccessToken()->delete();
    }

    public function checkEmailUniqueness(string $correo, ?int $excludeUserId = null): bool
    {
        $query = User::where('correo', $correo);
        if ($excludeUserId) {
            $query->where('id', '!=', $excludeUserId);
        }
        return !$query->exists();
    }

    public function checkUsernameUniqueness(string $usuario, ?int $excludeUserId = null): bool
    {
        $query = User::where('usuario', $usuario);
        if ($excludeUserId) {
            $query->where('id', '!=', $excludeUserId);
        }
        return !$query->exists();
    }

    public function updateProfile(User $user, array $data): User
    {
        $user->update($data);
        return $user->fresh();
    }
}
