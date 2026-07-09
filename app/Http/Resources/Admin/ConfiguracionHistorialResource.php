<?php

namespace App\Http\Resources\Admin;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ConfiguracionHistorialResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'configuracion_id' => $this->configuracion_id,
            'version' => $this->version,
            'valor_anterior' => $this->valor_anterior,
            'valor_nuevo' => $this->valor_nuevo,
            'usuario' => $this->when($this->relationLoaded('usuario') && $this->usuario, function () {
                return [
                    'id' => $this->usuario->id,
                    'nombres' => $this->usuario->nombres,
                    'usuario' => $this->usuario->usuario,
                    'correo' => $this->usuario->correo,
                ];
            }),
            'ip_address' => $this->ip_address,
            'user_agent' => $this->user_agent,
            'descripcion' => $this->descripcion,
            'created_at' => $this->created_at,
        ];
    }
}
