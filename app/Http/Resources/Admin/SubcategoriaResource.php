<?php

/**
 * Recurso de subcategoría (Admin).
 *
 * Descripción:
 *   Transforma el modelo Subcategoria en un array JSON con su relación
 *   hacia la categoría padre (si está cargada) y el conteo de lugares.
 *
 * Responsabilidad:
 *   - Exponer los campos de la subcategoría y anidar la categoría padre
 *     mediante CategoriaResource.
 *   - Proveer el conteo de lugares asociados (lugares_count).
 *
 * Datos que devuelve:
 *   id, nombre, tipo, descripcion, icono, categoria_id, categoria{},
 *   activa, lugares_count, created_at, updated_at.
 *
 * Relación con otros archivos:
 *   - Devuelto por Admin\SubcategoriaController@index y @show.
 *   - Usado por Admin\CategoriaResource y Admin\LugarResource para
 *     anidar subcategorías.
 *   - También referenciado por Turismo\LugarResource.
 *
 * Visible para el usuario:
 *   Solo administradores directamente. Indirectamente visible en recursos
 *   públicos de turismo a través de Turismo\LugarResource.
 */

namespace App\Http\Resources\Admin;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class SubcategoriaResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'nombre' => $this->nombre,
            'tipo' => $this->tipo,
            'descripcion' => $this->descripcion,
            'icono' => $this->icono,
            'categoria_id' => $this->categoria_id,
            'categoria' => new CategoriaResource($this->whenLoaded('categoria')),
            'activa' => $this->activa,
            'lugares_count' => $this->whenCounted('lugares'),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
