<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;

class AparienciaController extends Controller
{
    public function index()
    {
        $grupos = ['branding', 'tema', 'splash', 'empty_states'];
        $data = [];
        foreach ($grupos as $grupo) {
            $data[$grupo] = \App\Models\Configuracion::grupo($grupo);
        }

        return $this->success($data, 'Configuración de apariencia');
    }

    public function pantalla(string $pantalla)
    {
        $grupo = "pantalla_{$pantalla}";
        $data = \App\Models\Configuracion::grupo($grupo);

        return $this->success($data, "Configuración de pantalla: {$pantalla}");
    }
}
