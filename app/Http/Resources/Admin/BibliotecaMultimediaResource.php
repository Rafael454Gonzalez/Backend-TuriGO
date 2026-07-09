<?php

namespace App\Http\Resources\Admin;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class BibliotecaMultimediaResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'uuid' => $this->uuid,
            'slug' => $this->slug,
            'nombre' => $this->nombre,
            'tipo' => $this->tipo,
            'libreria' => $this->libreria,
            'valor' => $this->valor,
            'archivo' => $this->archivo,
            'url' => $this->url,
            'metadata' => $this->metadata,
            'thumbnail' => $this->thumbnail,
            'alt_text' => $this->alt_text,
            'activo' => $this->activo,
            'activo_desde' => $this->activo_desde,
            'activo_hasta' => $this->activo_hasta,
            'orden' => $this->orden,
            'descripcion' => $this->descripcion,
            'tags' => $this->tags,
            'usuario_id' => $this->usuario_id,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
