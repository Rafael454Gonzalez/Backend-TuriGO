<?php

/**
 * Solicitud para crear una nueva subcategoría (Admin).
 *
 * Descripción:
 *   Valida los datos enviados para asociar una subcategoría a una categoría
 *   padre dentro del panel de administración.
 *
 * Responsabilidad:
 *   - Asegurar que el nombre y la categoría padre sean obligatorios y que
 *     el categoria_id exista en la tabla correspondiente.
 *
 * Validaciones:
 *   - nombre       : requerido, string, max 255.
 *   - tipo         : opcional, string, max 50.
 *   - descripcion  : opcional, string, max 1000.
 *   - icono        : opcional, string, max 50.
 *   - categoria_id : requerido, entero, existe en categorias.id.
 *   - activa       : opcional, booleano.
 *
 * Relación con otros archivos:
 *   - Usado por Admin\SubcategoriaController@store.
 *   - Ruta POST /api/admin/subcategorias.
 *
 * Visible para el usuario:
 *   Solo administradores. Devuelve errores de validación en JSON (422).
 */

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreSubcategoriaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nombre' => ['required', 'string', 'max:255'],
            'tipo' => ['nullable', 'string', 'max:50'],
            'descripcion' => ['nullable', 'string', 'max:1000'],
            'icono' => ['nullable', 'string', 'max:50'],
            'categoria_id' => ['required', 'integer', 'exists:categorias,id'],
            'activa' => ['nullable', 'boolean'],
        ];
    }
}
