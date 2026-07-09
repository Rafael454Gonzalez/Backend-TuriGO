<?php

/**
 * ===========================================================
 * Archivo: SubcategoriaController.php
 * ===========================================================
 *
 * Descripción:
 * Controlador para la administración de subcategorías
 * asociadas a una categoría (ej: Playas, Montañas dentro
 * de Zonas Turísticas).
 *
 * Responsabilidad:
 * CRUD completo de subcategorías. Cada subcategoría pertenece
 * a una categoría padre mediante clave foránea categoria_id.
 *
 * Endpoints:
 * - GET    /api/admin/subcategorias       -> Lista todas
 * - GET    /api/admin/subcategorias/{id}  -> Muestra una
 * - POST   /api/admin/subcategorias       -> Crea una nueva
 * - PUT    /api/admin/subcategorias/{id}  -> Actualiza
 * - DELETE /api/admin/subcategorias/{id}  -> Elimina
 *
 * Modelo:
 * - App\Models\Subcategoria
 *
 * Uso en la aplicación:
 * Consumido por el panel de administración del frontend.
 */

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreSubcategoriaRequest;
use App\Http\Requests\Admin\UpdateSubcategoriaRequest;
use App\Http\Resources\Admin\SubcategoriaResource;
use App\Services\Admin\SubcategoriaService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SubcategoriaController extends Controller
{
    public function __construct(
        private readonly SubcategoriaService $subcategoriaService
    ) {}

    public function index(Request $request): JsonResponse
    {
        $subcategorias = $this->subcategoriaService->listar(
            $request->only('categoria_id', 'tipo')
        );
        return $this->success(SubcategoriaResource::collection($subcategorias));
    }

    public function show(int $id): JsonResponse
    {
        $subcategoria = $this->subcategoriaService->obtener($id);
        return $this->success(new SubcategoriaResource($subcategoria));
    }

    public function store(StoreSubcategoriaRequest $request): JsonResponse
    {
        $subcategoria = $this->subcategoriaService->crear($request->validated());
        return $this->success(
            new SubcategoriaResource($subcategoria),
            'Subcategoría creada exitosamente',
            201
        );
    }

    public function update(UpdateSubcategoriaRequest $request, int $id): JsonResponse
    {
        $subcategoria = $this->subcategoriaService->actualizar($id, $request->validated());
        return $this->success(
            new SubcategoriaResource($subcategoria),
            'Subcategoría actualizada exitosamente'
        );
    }

    public function destroy(int $id): JsonResponse
    {
        $this->subcategoriaService->eliminar($id);
        return $this->success(null, 'Subcategoría eliminada exitosamente');
    }
}
