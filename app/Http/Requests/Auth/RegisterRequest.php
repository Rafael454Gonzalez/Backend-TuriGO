<?php

/**
 * Solicitud de registro de usuario (Auth).
 *
 * Descripción:
 *   Valida los datos enviados por un nuevo usuario para crear su cuenta en
 *   la plataforma.
 *
 * Responsabilidad:
 *   - Validar nombres, usuario (único), correo (único), contraseña segura y
 *     datos opcionales de ubicación.
 *   - Normalizar correo a minúsculas y limpiar espacios.
 *
 * Validaciones:
 *   - nombres : requerido, string, máximo 255 caracteres.
 *   - usuario : requerido, string, max 50, alpha_dash, único en tabla users.
 *   - correo  : requerido, email, max 255, único en users.correo.
 *   - password: requerido, string, min 9, mayúscula+minúscula+número.
 *   - telefono: opcional, string, max 20.
 *   - latitud : opcional, numérico.
 *   - longitud: opcional, numérico.
 *   - ubicacion: opcional, string, max 255.
 *
 * Relación con otros archivos:
 *   - Utilizado por AuthController@register.
 *   - Inyectado en la ruta POST /api/auth/register.
 *
 * Visible para el usuario:
 *   Sí, devuelve errores de validación en JSON con código 422.
 */

namespace App\Http\Requests\Auth;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class RegisterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nombres' => ['required', 'string', 'max:255'],
            'usuario' => [
                'required',
                'string',
                'max:50',
                'alpha_dash',
                Rule::unique('users'),
            ],
            'correo' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'correo'),
            ],
            'password' => [
                'required',
                'string',
                'min:9',
                'regex:/[A-Z]/',
                'regex:/[a-z]/',
                'regex:/[0-9]/',
            ],
            'telefono' => ['nullable', 'string', 'max:20'],
            'latitud' => ['nullable', 'numeric'],
            'longitud' => ['nullable', 'numeric'],
            'ubicacion' => ['nullable', 'string', 'max:255'],
        ];
    }

    public function messages(): array
    {
        return [
            'nombres.required' => 'Los nombres son obligatorios.',
            'usuario.required' => 'El nombre de usuario es obligatorio.',
            'usuario.unique' => 'Este nombre de usuario ya está registrado.',
            'usuario.alpha_dash' => 'El usuario solo puede contener letras, números, guiones y guiones bajos.',
            'correo.required' => 'El correo electrónico es obligatorio.',
            'correo.email' => 'Ingrese un correo electrónico válido.',
            'correo.unique' => 'Este correo electrónico ya está registrado.',
            'password.required' => 'La contraseña es obligatoria.',
            'password.min' => 'La contraseña debe tener al menos 9 caracteres.',
            'password.regex' => 'La contraseña debe contener mayúsculas, minúsculas y números.',
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'correo' => strtolower(trim($this->correo)),
            'usuario' => trim($this->usuario),
        ]);
    }
}
