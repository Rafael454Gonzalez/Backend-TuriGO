<?php

namespace App\Http\Resources\Public;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ConfiguracionResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'grupo' => $this->grupo,
            'clave' => $this->clave,
            'valor_tipado' => $this->valor_tipado,
        ];
    }
}
