<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreBibliotecaRequest;
use App\Http\Requests\Admin\UpdateBibliotecaRequest;
use App\Http\Requests\Admin\UploadFileRequest;
use App\Http\Resources\Admin\BibliotecaMultimediaResource;
use App\Services\Admin\BibliotecaService;

class BibliotecaMultimediaController extends Controller
{
    public function __construct(
        protected BibliotecaService $bibliotecaService
    ) {}

    public function index()
    {
        $filtros = request()->only(['tipo', 'tag', 'search', 'activo', 'sort_by', 'sort_dir', 'per_page']);
        $recursos = $this->bibliotecaService->listar($filtros);
        return $this->success(BibliotecaMultimediaResource::collection($recursos), 'Listado de recursos multimedia');
    }

    public function store(StoreBibliotecaRequest $request)
    {
        $recurso = $this->bibliotecaService->crear($request->validated());
        return $this->success(new BibliotecaMultimediaResource($recurso), 'Recurso creado exitosamente', 201);
    }

    public function show(int $id)
    {
        $recurso = \App\Models\BibliotecaMultimedia::findOrFail($id);
        return $this->success(new BibliotecaMultimediaResource($recurso), 'Detalle del recurso');
    }

    public function update(int $id, UpdateBibliotecaRequest $request)
    {
        $recurso = $this->bibliotecaService->actualizar($id, $request->validated());
        return $this->success(new BibliotecaMultimediaResource($recurso), 'Recurso actualizado exitosamente');
    }

    public function destroy(int $id)
    {
        $this->bibliotecaService->eliminar($id);
        return $this->success(null, 'Recurso desactivado exitosamente');
    }

    public function toggle(int $id)
    {
        $this->bibliotecaService->toggleActivo($id);
        $recurso = \App\Models\BibliotecaMultimedia::findOrFail($id);
        $estado = $recurso->activo ? 'activado' : 'desactivado';
        return $this->success(new BibliotecaMultimediaResource($recurso), "Recurso {$estado} exitosamente");
    }

    public function upload(UploadFileRequest $request)
    {
        $fileData = $this->bibliotecaService->subirArchivo($request->file('file'));
        $file = $request->file('file');
        $data = array_merge($request->validated(), $fileData, [
            'nombre' => $request->input('nombre', $file->getClientOriginalName()),
            'tipo' => $request->input('tipo'),
            'valor' => $request->input('valor', $file->getClientOriginalName()),
        ]);
        $recurso = $this->bibliotecaService->crear($data);
        return $this->success(new BibliotecaMultimediaResource($recurso), 'Archivo subido y recurso creado', 201);
    }
}
