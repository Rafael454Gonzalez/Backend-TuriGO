<?php

/**
 * Recurso de lugar turístico (Admin).
 *
 * Descripción:
 *   Transforma el modelo Lugar en un array JSON completo para el panel de
 *   administración, incluyendo relaciones con categoría y subcategoría,
 *   así como el conteo de comentarios.
 *
 * Responsabilidad:
 *   - Exponer todos los campos del lugar (nombre, descripción, dirección,
 *     coordenadas, fotos, rating, etc.).
 *   - Anidar categoria y subcategoria cuando las relaciones están cargadas.
 *   - Proveer comentarios_count para métricas rápidas.
 *
 * Datos que devuelve:
 *   id, nombre, descripcion, direccion, telefono, horario, categoria_id,
 *   subcategoria_id, categoria{}, subcategoria{}, tipo, lat, lng,
 *   rating_promedio, fotos[], activo, comentarios_count,
 *   created_at, updated_at.
 *
 * Relación con otros archivos:
 *   - Devuelto por Admin\LugarController@index y @show.
 *   - Anida Admin\CategoriaResource y Admin\SubcategoriaResource.
 *
 * Visible para el usuario:
 *   Solo administradores. Los usuarios de turismo usan Turismo\LugarResource
 *   que expone un subconjunto de campos.
 */

namespace App\Http\Resources\Admin;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class LugarResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'nombre' => $this->nombre,
            'descripcion' => $this->descripcion,
            'direccion' => $this->direccion,
            'telefono' => $this->telefono,
            'horario' => $this->horario,
            'categoria_id' => $this->categoria_id,
            'subcategoria_id' => $this->subcategoria_id,
            'categoria' => new CategoriaResource($this->whenLoaded('categoria')),
            'subcategoria' => new SubcategoriaResource($this->whenLoaded('subcategoria')),
            'tipo' => $this->tipo,
            'lat' => $this->lat,
            'lng' => $this->lng,
            'rating_promedio' => $this->rating_promedio,
            'fotos' => $this->fotos,
            'activo' => $this->activo,
            'comentarios_count' => $this->whenCounted('comentarios'),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
