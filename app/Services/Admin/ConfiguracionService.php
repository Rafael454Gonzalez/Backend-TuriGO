<?php

namespace App\Services\Admin;

use App\Models\Configuracion;
use App\Models\ConfiguracionHistorial;

class ConfiguracionService
{
    public function obtenerGrupo(string $grupo, string $locale = 'es')
    {
        return Configuracion::where('grupo', $grupo)
            ->where('locale', $locale)
            ->where('activo', true)
            ->orderBy('clave')
            ->get();
    }

    public function actualizarGrupo(string $grupo, array $configs): array
    {
        $results = [];
        foreach ($configs as $clave => $valor) {
            $config = Configuracion::where('grupo', $grupo)
                ->where('clave', $clave)
                ->first();

            if (!$config) continue;

            if (is_array($valor) && isset($valor['id'])) {
                $config->update([
                    'recurso_id' => $valor['id'],
                    'valor' => ['value' => ''],
                ]);
            } else {
                $config->update(['valor' => ['value' => $valor]]);
            }

            $results[] = $config->fresh();
        }
        return $results;
    }

    public function actualizarBatch(array $data): array
    {
        $results = [];

        foreach ($data as $item) {
            $config = Configuracion::findOrFail($item['id']);
            $updateData = ['valor' => $item['valor']];

            if (isset($item['recurso_id'])) {
                $updateData['recurso_id'] = $item['recurso_id'];
            }

            $config->update($updateData);
            $results[] = $config->fresh();
        }

        return $results;
    }

    public function obtenerHistorial(int $configuracionId)
    {
        return ConfiguracionHistorial::where('configuracion_id', $configuracionId)
            ->orderBy('version', 'desc')
            ->get();
    }

    public function restaurarVersion(int $historialId): Configuracion
    {
        $historial = ConfiguracionHistorial::findOrFail($historialId);
        $config = Configuracion::findOrFail($historial->configuracion_id);

        $config->update(['valor' => $historial->valor_anterior]);

        return $config->fresh();
    }
}
