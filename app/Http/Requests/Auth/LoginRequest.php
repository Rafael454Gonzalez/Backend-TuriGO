<?php

/**
 * Solicitud de inicio de sesión (Auth).
 *
 * Descripción:
 *   Valida y prepara las credenciales del usuario (correo y contraseña) para
 *   autenticarse en la aplicación.
 *
 * Responsabilidad:
 *   - Asegurar que el correo existe, tiene formato válido y la contraseña no
 *     está vacía.
 *   - Normalizar el correo a minúsculas y eliminar espacios en blanco.
 *
 * Validaciones:
 *   - correo  : requerido, formato email válido.
 *   - password: requerido, string.
 *
 * Relación con otros archivos:
 *   - Utilizado por AuthController@login.
 *   - Inyectado como dependencia en la ruta POST /api/auth/login.
 *
 * Visible para el usuario:
 *   Sí, devuelve errores de validación en JSON con código 422.
 */

namespace App\Http\Requests\Auth;

use Illuminate\Foundation\Http\FormRequest;

class LoginRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'correo' => ['required', 'email'],
            'password' => ['required', 'string'],
        ];
    }

    public function messages(): array
    {
        return [
            'correo.required' => 'El correo electrónico es obligatorio.',
            'correo.email' => 'Ingrese un correo electrónico válido.',
            'password.required' => 'La contraseña es obligatoria.',
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'correo' => strtolower(trim($this->correo)),
        ]);
    }
}
