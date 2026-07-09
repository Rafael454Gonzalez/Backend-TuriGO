<?php

/**
 * Solicitud para crear una nueva categoría (Admin).
 *
 * Descripción:
 *   Valida los datos enviados desde el panel de administración para dar de
 *   alta una categoría de lugares turísticos.
 *
 * Responsabilidad:
 *   - Garantizar que el nombre sea obligatorio y los campos opcionales tengan
 *     el formato y longitud correctos.
 *
 * Validaciones:
 *   - nombre      : requerido, string, max 255.
 *   - tipo        : opcional, string, max 50.
 *   - descripcion : opcional, string, max 1000.
 *   - icono       : opcional, string, max 50.
 *   - activa      : opcional, booleano.
 *
 * Relación con otros archivos:
 *   - Usado por Admin\CategoriaController@store.
 *   - Ruta POST /api/admin/categorias.
 *
 * Visible para el usuario:
 *   Solo administradores. Devuelve errores de validación en JSON (422).
 */

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class StoreCategoriaRequest extends FormRequest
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
            'activa' => ['nullable', 'boolean'],
        ];
    }
}
