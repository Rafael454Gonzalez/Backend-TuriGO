<?php

/**
 * Solicitud para actualizar un lugar turístico existente (Admin).
 *
 * Descripción:
 *   Valida los datos enviados para modificar parcial o totalmente un lugar
 *   (zona, hotel o restaurante) desde el panel de administración.
 *
 * Responsabilidad:
 *   - Permitir actualización parcial ("sometimes") en todos los campos
 *     principales, incluyendo tipo, coordenadas y relaciones.
 *
 * Validaciones:
 *   - nombre          : a veces requerido, string, max 255.
 *   - descripcion     : opcional, string, max 2000.
 *   - direccion       : opcional, string, max 500.
 *   - telefono        : opcional, string, max 20.
 *   - horario         : opcional, string, max 255.
 *   - categoria_id    : opcional, entero, existe en categorias.id.
 *   - subcategoria_id : opcional, entero, existe en subcategorias.id.
 *   - tipo            : a veces requerido, string, in: zona, hotel, restaurante.
 *   - lat             : a veces requerido, numérico.
 *   - lng             : a veces requerido, numérico.
 *   - rating_promedio : opcional, numérico, entre 0 y 5.
 *   - fotos           : opcional, array.
 *   - fotos.*         : string.
 *   - activo          : opcional, booleano.
 *
 * Relación con otros archivos:
 *   - Usado por Admin\LugarController@update.
 *   - Ruta PUT /api/admin/lugares/{lugar}.
 *
 * Visible para el usuario:
 *   Solo administradores. Devuelve errores de validación en JSON (422).
 */

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateLugarRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nombre' => ['sometimes', 'string', 'max:255'],
            'descripcion' => ['nullable', 'string', 'max:2000'],
            'direccion' => ['nullable', 'string', 'max:500'],
            'telefono' => ['nullable', 'string', 'max:20'],
            'horario' => ['nullable', 'string', 'max:255'],
            'categoria_id' => ['nullable', 'integer', 'exists:categorias,id'],
            'subcategoria_id' => ['nullable', 'integer', 'exists:subcategorias,id'],
            'tipo' => ['sometimes', 'string', Rule::in(['zona', 'hotel', 'restaurante'])],
            'lat' => ['sometimes', 'numeric'],
            'lng' => ['sometimes', 'numeric'],
            'rating_promedio' => ['nullable', 'numeric', 'min:0', 'max:5'],
            'fotos' => ['nullable', 'array'],
            'fotos.*' => ['string'],
            'activo' => ['nullable', 'boolean'],
        ];
    }
}
