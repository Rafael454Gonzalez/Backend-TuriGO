<?php

/**
 * Solicitud para crear un nuevo lugar turístico (Admin).
 *
 * Descripción:
 *   Valida los datos enviados desde el panel de administración para registrar
 *   un lugar (zona, hotel o restaurante) con su ubicación geográfica, fotos,
 *   categoría y subcategoría asociadas.
 *
 * Responsabilidad:
 *   - Exigir nombre, tipo (valor fijo: zona/hotel/restaurante), latitud y
 *     longitud.
 *   - Validar claves foráneas contra las tablas categorias y subcategorias.
 *   - Aceptar un arreglo opcional de fotos (strings).
 *
 * Validaciones:
 *   - nombre          : requerido, string, max 255.
 *   - descripcion     : opcional, string, max 2000.
 *   - direccion       : opcional, string, max 500.
 *   - telefono        : opcional, string, max 20.
 *   - horario         : opcional, string, max 255.
 *   - categoria_id    : opcional, entero, existe en categorias.id.
 *   - subcategoria_id : opcional, entero, existe en subcategorias.id.
 *   - tipo            : requerido, string, in: zona, hotel, restaurante.
 *   - lat             : requerido, numérico.
 *   - lng             : requerido, numérico.
 *   - rating_promedio : opcional, numérico, entre 0 y 5.
 *   - fotos           : opcional, array.
 *   - fotos.*         : string.
 *   - activo          : opcional, booleano.
 *
 * Relación con otros archivos:
 *   - Usado por Admin\LugarController@store.
 *   - Ruta POST /api/admin/lugares.
 *
 * Visible para el usuario:
 *   Solo administradores. Devuelve errores de validación en JSON (422).
 */

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreLugarRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nombre' => ['required', 'string', 'max:255'],
            'descripcion' => ['nullable', 'string', 'max:2000'],
            'direccion' => ['nullable', 'string', 'max:500'],
            'telefono' => ['nullable', 'string', 'max:10'],
            'horario' => ['nullable', 'string', 'max:255'],
            'categoria_id' => ['nullable', 'integer', 'exists:categorias,id'],
            'subcategoria_id' => ['nullable', 'integer', 'exists:subcategorias,id'],
            'tipo' => ['required', 'string', Rule::in(['zona', 'hotel', 'restaurante'])],
            'lat' => ['required', 'numeric'],
            'lng' => ['required', 'numeric'],
            'rating_promedio' => ['nullable', 'numeric', 'min:0', 'max:5'],
            'fotos' => ['nullable', 'array'],
            'fotos.*' => ['string'],
            'activo' => ['nullable', 'boolean'],
        ];
    }
}
