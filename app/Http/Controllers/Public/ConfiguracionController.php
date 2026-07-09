<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Configuracion;
use Illuminate\Http\JsonResponse;

class ConfiguracionController extends Controller
{
    public function grupo(string $grupo): JsonResponse
    {
        $locale = request('locale', 'es');
        $data = Configuracion::grupo($grupo, $locale);
        return $this->success($data);
    }

    public function clave(string $clave): JsonResponse
    {
        $value = Configuracion::obtener($clave);
        return $this->success(['clave' => $clave, 'valor' => $value]);
    }
}
