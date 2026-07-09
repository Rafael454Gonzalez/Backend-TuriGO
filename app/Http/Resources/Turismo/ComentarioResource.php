<?php

/**
 * Recurso de comentario público (Turismo).
 *
 * Descripción:
 *   Transforma el modelo Comentario en un array JSON con la información
 *   de la reseña y el usuario que la escribió.
 *
 * Responsabilidad:
 *   - Exponer el texto del comentario, rating, estado, lugar asociado y
 *     fechas.
 *   - Anidar el usuario autor mediante UserResource.
 *
 * Datos que devuelve:
 *   id, comentario, rating, estado, usuario{}, lugar_id,
 *   created_at, updated_at.
 *
 * Relación con otros archivos:
 *   - Devuelto por Turismo\ComentarioController@index y @show.
 *   - Anidado dentro de Turismo\LugarResource.
 *   - Utiliza Auth\UserResource para representar al autor.
 *
 * Visible para el usuario:
 *   Sí, cualquier visitante puede ver los comentarios de un lugar.
 */

namespace App\Http\Resources\Turismo;

use App\Http\Resources\Auth\UserResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ComentarioResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'comentario' => $this->comentario,
            'rating' => $this->rating,
            'estado' => $this->estado,
            'usuario' => new UserResource($this->whenLoaded('usuario')),
            'lugar_id' => $this->lugar_id,
            'lugar' => $this->whenLoaded('lugar', fn() => [
                'id' => $this->lugar->id,
                'nombre' => $this->lugar->nombre,
            ]),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
