<?php

/**
 * Solicitud para actualizar una subcategoría existente (Admin).
 *
 * Descripción:
 *   Valida los datos enviados para modificar parcial o totalmente una
 *   subcategoría en el panel de administración.
 *
 * Responsabilidad:
 *   - Permitir actualización parcial ("sometimes") y verificar que el
 *     categoria_id opcional exista en la base de datos.
 *
 * Validaciones:
 *   - nombre       : a veces requerido, string, max 255.
 *   - tipo         : opcional, string, max 50.
 *   - descripcion  : opcional, string, max 1000.
 *   - icono        : opcional, string, max 50.
 *   - categoria_id : a veces requerido, entero, existe en categorias.id.
 *   - activa       : opcional, booleano.
 *
 * Relación con otros archivos:
 *   - Usado por Admin\SubcategoriaController@update.
 *   - Ruta PUT /api/admin/subcategorias/{subcategoria}.
 *
 * Visible para el usuario:
 *   Solo administradores. Devuelve errores de validación en JSON (422).
 */

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class UpdateSubcategoriaRequest extends FormRequest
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
            'categoria_id' => ['sometimes', 'integer', 'exists:categorias,id'],
            'activa' => ['nullable', 'boolean'],
        ];
    }
}
