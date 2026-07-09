<?php

/**
 * Solicitud para actualizar una categoría existente (Admin).
 *
 * Descripción:
 *   Valida los datos enviados para modificar parcial o totalmente una
 *   categoría en el panel de administración.
 *
 * Responsabilidad:
 *   - Permitir actualización parcial mediante la regla "sometimes".
 *   - Mantener la misma cobertura de validación que StoreCategoriaRequest.
 *
 * Validaciones:
 *   - nombre      : a veces requerido, string, max 255.
 *   - tipo        : opcional, string, max 50.
 *   - descripcion : opcional, string, max 1000.
 *   - icono       : opcional, string, max 50.
 *   - activa      : opcional, booleano.
 *
 * Relación con otros archivos:
 *   - Usado por Admin\CategoriaController@update.
 *   - Ruta PUT /api/admin/categorias/{categoria}.
 *
 * Visible para el usuario:
 *   Solo administradores. Devuelve errores de validación en JSON (422).
 */

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class UpdateCategoriaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nombre' => ['sometimes', 'string', 'max:255'],
            'tipo' => ['nullable', 'string', 'max:50'],
            'descripcion' => ['nullable', 'string', 'max:1000'],
            'icono' => ['nullable', 'string', 'max:50'],
            'activa' => ['nullable', 'boolean'],
        ];
    }
}
