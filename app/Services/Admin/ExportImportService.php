<?php

namespace App\Services\Admin;

use App\Models\Configuracion;
use Illuminate\Support\Facades\Validator;

class ExportImportService
{
    public function exportarConfiguraciones(): array
    {
        return Configuracion::where('activo', true)
            ->orderBy('grupo')
            ->orderBy('clave')
            ->get()
            ->map(function ($config) {
                return [
                    'grupo' => $config->grupo,
                    'clave' => $config->clave,
                    'tipo' => $config->tipo,
                    'valor' => $config->valor,
                    'locale' => $config->locale,
                    'descripcion' => $config->descripcion,
                ];
            })
            ->toArray();
    }

    public function importarConfiguraciones(array $data): array
    {
        $results = [
            'imported' => 0,
            'skipped' => 0,
            'errors' => [],
        ];

        $validator = Validator::make($data, [
            '*.grupo' => 'required|string|max:100',
            '*.clave' => 'required|string|max:100',
            '*.tipo' => 'required|string|in:texto,numero,booleano,json,recurso,color',
            '*.valor' => 'required',
            '*.locale' => 'nullable|string|size:2',
            '*.descripcion' => 'nullable|string|max:500',
        ]);

        if ($validator->fails()) {
            throw new \InvalidArgumentException($validator->errors()->first());
        }

        foreach ($data as $index => $item) {
            try {
                $existing = Configuracion::where('grupo', $item['grupo'])
                    ->where('clave', $item['clave'])
                    ->where('locale', $item['locale'] ?? 'es')
                    ->first();

                if ($existing) {
                    $existing->update([
                        'valor' => $item['valor'],
                        'tipo' => $item['tipo'],
                        'descripcion' => $item['descripcion'] ?? $existing->descripcion,
                    ]);
                    $results['imported']++;
                } else {
                    Configuracion::create([
                        'grupo' => $item['grupo'],
                        'clave' => $item['clave'],
                        'tipo' => $item['tipo'],
                        'valor' => $item['valor'],
                        'locale' => $item['locale'] ?? 'es',
                        'descripcion' => $item['descripcion'] ?? '',
                        'activo' => true,
                    ]);
                    $results['imported']++;
                }
            } catch (\Exception $e) {
                $results['errors'][] = "Error en índice {$index}: {$e->getMessage()}";
                $results['skipped']++;
            }
        }

        return $results;
    }
}
