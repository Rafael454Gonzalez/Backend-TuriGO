<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateConfiguracionRequest;
use App\Http\Resources\Admin\ConfiguracionResource;
use App\Http\Resources\Admin\ConfiguracionHistorialResource;
use App\Services\Admin\ConfiguracionService;
use Illuminate\Http\Request;

class ConfiguracionController extends Controller
{
    public function __construct(
        protected ConfiguracionService $configuracionService
    ) {}

    public function index(Request $request)
    {
        $grupo = $request->input('grupo');
        $locale = $request->input('locale', 'es');

        $query = \App\Models\Configuracion::with('recurso')->where('activo', true);

        if ($grupo) {
            $query->where('grupo', $grupo)->where('locale', $locale);
        }

        $configuraciones = $query->orderBy('grupo')->orderBy('clave')->get();

        return $this->success(ConfiguracionResource::collection($configuraciones), 'Listado de configuraciones');
    }

    public function update(UpdateConfiguracionRequest $request)
    {
        $resultados = $this->configuracionService->actualizarBatch($request->input('configs'));
        return $this->success(ConfiguracionResource::collection($resultados), 'Configuraciones actualizadas exitosamente');
    }

    public function actualizarGrupo(Request $request, string $grupo)
    {
        $validated = $request->validate([
            'branding' => 'sometimes|array',
            'tema' => 'sometimes|array',
        ]);

        $configs = $validated[$grupo] ?? $validated;
        $resultados = $this->configuracionService->actualizarGrupo($grupo, $configs);
        return $this->success($resultados, "{$grupo} actualizado exitosamente");
    }

    public function historial(int $id)
    {
        $historial = $this->configuracionService->obtenerHistorial($id);
        return $this->success(ConfiguracionHistorialResource::collection($historial), 'Historial de la configuración');
    }

    public function restaurar(int $id)
    {
        $config = $this->configuracionService->restaurarVersion($id);
        return $this->success(new ConfiguracionResource($config), 'Versión restaurada exitosamente');
    }
}
