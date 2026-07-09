<?php

/**
 * Recurso de categoría pública (Turismo).
 *
 * Descripción:
 *   Transforma el modelo Categoria en un array JSON ligero para el módulo
 *   de turismo, incluyendo sus subcategorías cuando están cargadas.
 *
 * Responsabilidad:
 *   - Exponer solo los campos necesarios para el frontend turístico
 *     (id, nombre, tipo, icono).
 *   - Anidar subcategorías mediante Admin\SubcategoriaResource cuando la
 *     relación fue cargada con eager loading.
 *
 * Datos que devuelve:
 *   id, nombre, tipo, icono, subcategorias[].
 *
 * Relación con otros archivos:
 *   - Devuelto por Turismo\CategoriaController@index y @show.
 *   - Anidado dentro de Turismo\LugarResource.
 *
 * Visible para el usuario:
 *   Sí, es la representación pública de una categoría.
 */

namespace App\Http\Resources\Turismo;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CategoriaResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'nombre' => $this->nombre,
            'tipo' => $this->tipo,
            'icono' => $this->icono,
            'subcategorias' => \App\Http\Resources\Admin\SubcategoriaResource::collection($this->whenLoaded('subcategorias')),
        ];
    }
}
