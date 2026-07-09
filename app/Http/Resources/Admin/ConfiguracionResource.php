<?php

namespace App\Http\Resources\Admin;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ConfiguracionResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'grupo' => $this->grupo,
            'clave' => $this->clave,
            'tipo' => $this->tipo,
            'valor' => $this->valor,
            'valor_tipado' => $this->valor_tipado,
            'locale' => $this->locale,
            'descripcion' => $this->descripcion,
            'activo' => $this->activo,
            'recurso' => $this->when($this->relationLoaded('recurso') && $this->recurso, function () {
                return new BibliotecaMultimediaResource($this->recurso);
            }),
            'recurso_id' => $this->recurso_id,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
