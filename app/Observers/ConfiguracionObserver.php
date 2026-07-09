<?php

namespace App\Observers;

use App\Models\Configuracion;
use App\Models\ConfiguracionHistorial;

class ConfiguracionObserver
{
    public function updated(Configuracion $config): void
    {
        $original = $config->getOriginal();
        if (isset($original['valor']) && $original['valor'] !== $config->valor) {
            $latestVersion = ConfiguracionHistorial::where('configuracion_id', $config->id)->max('version') ?? 0;
            ConfiguracionHistorial::create([
                'configuracion_id' => $config->id,
                'grupo' => $config->grupo,
                'clave' => $config->clave,
                'valor_anterior' => json_decode($original['valor'] ?? 'null', true),
                'valor_nuevo' => $config->valor,
                'usuario_id' => auth()->id() ?? 1,
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
                'version' => $latestVersion + 1,
                'descripcion' => "Cambio en {$config->grupo}:{$config->clave}",
            ]);
        }
    }
}
