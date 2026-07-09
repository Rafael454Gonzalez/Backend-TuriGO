<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Http\Resources\Public\BibliotecaMultimediaResource;
use App\Models\BibliotecaMultimedia;

class BibliotecaController extends Controller
{
    public function index()
    {
        $recursos = BibliotecaMultimedia::activos()
            ->orderBy('orden')
            ->orderBy('nombre')
            ->get();

        return $this->success(BibliotecaMultimediaResource::collection($recursos), 'Biblioteca multimedia pública');
    }

    public function porTipo(string $tipo)
    {
        $recursos = BibliotecaMultimedia::activos()
            ->porTipo($tipo)
            ->orderBy('orden')
            ->get();

        return $this->success(BibliotecaMultimediaResource::collection($recursos), "Recursos de tipo: {$tipo}");
    }

    public function porTag(string $tag)
    {
        $recursos = BibliotecaMultimedia::activos()
            ->conTag($tag)
            ->orderBy('orden')
            ->get();

        return $this->success(BibliotecaMultimediaResource::collection($recursos), "Recursos con tag: {$tag}");
    }

    public function show(string $slug)
    {
        $recurso = BibliotecaMultimedia::where('slug', $slug)
            ->where('activo', true)
            ->firstOrFail();

        return $this->success(new BibliotecaMultimediaResource($recurso), 'Detalle del recurso');
    }
}
