<?php

/**
 * Recurso de lugar turístico público (Turismo).
 *
 * Descripción:
 *   Transforma el modelo Lugar en un array JSON optimizado para el lado
 *   público (turistas). Incluye categoría, subcategoría, comentarios y un
 *   indicador "es_favorito" que depende del usuario autenticado.
 *
 * Responsabilidad:
 *   - Exponer datos del lugar relevantes para el turista (nombre,
 *     descripción, fotos, rating, coordenadas, horario, etc.).
 *   - Calcular en tiempo real si el lugar es favorito del usuario logueado.
 *   - Anidar comentarios mediante ComentarioResource y subcategoría
 *     mediante Admin\SubcategoriaResource.
 *
 * Datos que devuelve:
 *   id, nombre, descripcion, direccion, telefono, horario, categoria{},
 *   subcategoria{}, tipo, lat, lng, rating_promedio, fotos[],
 *   comentarios[], comentarios_count, es_favorito (bool).
 *
 * Relación con otros archivos:
 *   - Devuelto por Turismo\LugarController@index y @show.
 *   - Anida Turismo\CategoriaResource, Admin\SubcategoriaResource y
 *     Turismo\ComentarioResource.
 *
 * Visible para el usuario:
 *   Sí, es el recurso principal del módulo de turismo.
 */

namespace App\Http\Resources\Turismo;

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
            'categoria' => new CategoriaResource($this->whenLoaded('categoria')),
            'subcategoria' => new \App\Http\Resources\Admin\SubcategoriaResource($this->whenLoaded('subcategoria')),
            'tipo' => $this->tipo,
            'lat' => $this->lat,
            'lng' => $this->lng,
            'rating_promedio' => $this->rating_promedio,
            'fotos' => $this->fotos,
            'comentarios' => ComentarioResource::collection($this->whenLoaded('comentarios')),
            'comentarios_count' => $this->whenCounted('comentarios'),
            'es_favorito' => $this->when(
                $request->user(),
                fn() => $request->user()->favoritos()->where('lugar_id', $this->id)->exists(),
                false
            ),
        ];
    }
}
