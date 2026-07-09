<?php

/**
 * Recurso de categoría (Admin).
 *
 * Descripción:
 *   Transforma el modelo Categoria en un array JSON incluyendo el conteo de
 *   subcategorías y lugares asociados, así como la colección de subcategorías
 *   cuando la relación está cargada.
 *
 * Responsabilidad:
 *   - Proveer al panel de administración todos los datos de la categoría
 *     más sus métricas (subcategorías_count, lugares_count).
 *   - Anidar subcategorías mediante SubcategoriaResource cuando se haya
 *     usado el eager loading correspondiente.
 *
 * Datos que devuelve:
 *   id, nombre, tipo, descripcion, icono, activa, subcategorias_count,
 *   lugares_count, subcategorias[], created_at, updated_at.
 *
 * Relación con otros archivos:
 *   - Devuelto por Admin\CategoriaController@index y @show.
 *   - Usado por Admin\LugarResource y Admin\SubcategoriaResource para
 *     anidar la categoría padre.
 *
 * Visible para el usuario:
 *   Solo administradores. Los usuarios de turismo tienen su propia versión
 *   (Turismo\CategoriaResource) con menos campos.
 */

namespace App\Http\Resources\Admin;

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
            'descripcion' => $this->descripcion,
            'icono' => $this->icono,
            'activa' => $this->activa,
            'subcategorias_count' => $this->whenCounted('subcategorias'),
            'lugares_count' => $this->whenCounted('lugares'),
            'subcategorias' => SubcategoriaResource::collection($this->whenLoaded('subcategorias')),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
