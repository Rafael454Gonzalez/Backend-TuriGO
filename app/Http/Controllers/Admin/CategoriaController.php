<?php

/**
 * ===========================================================
 * Archivo: CategoriaController.php
 * ===========================================================
 *
 * Descripción:
 * Controlador para la administración de categorías de lugares
 * turísticos (ej: Zonas Turísticas, Hoteles, Restaurantes).
 *
 * Responsabilidad:
 * Gestionar el CRUD completo de categorías mediante API.
 * Solo accesible para usuarios con rol de administrador.
 *
 * Endpoints:
 * - GET    /api/admin/categorias       -> Lista todas
 * - GET    /api/admin/categorias/{id}  -> Muestra una
 * - POST   /api/admin/categorias       -> Crea una nueva
 * - PUT    /api/admin/categorias/{id}  -> Actualiza una
 * - DELETE /api/admin/categorias/{id}  -> Elimina una
 *
 * Modelo:
 * - App\Models\Categoria
 *
 * Uso en la aplicación:
 * Consumido por la sección de administración del frontend
 * móvil, específicamente en la pantalla de gestión de
 * categorías del panel admin.
 */

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreCategoriaRequest;
use App\Http\Requests\Admin\UpdateCategoriaRequest;
use App\Http\Resources\Admin\CategoriaResource;
use App\Services\Admin\CategoriaService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CategoriaController extends Controller
{
    public function __construct(
        private readonly CategoriaService $categoriaService
    ) {}

    public function index(Request $request): JsonResponse
    {
        $categorias = $this->categoriaService->listar($request->only('tipo', 'activa'));
        return $this->success(CategoriaResource::collection($categorias));
    }

    public function show(int $id): JsonResponse
    {
        $categoria = $this->categoriaService->obtener($id);
        return $this->success(new CategoriaResource($categoria));
    }

    public function store(StoreCategoriaRequest $request): JsonResponse
    {
        $categoria = $this->categoriaService->crear($request->validated());
        return $this->success(
            new CategoriaResource($categoria),
            'Categoría creada exitosamente',
            201
        );
    }

    public function update(UpdateCategoriaRequest $request, int $id): JsonResponse
    {
        $categoria = $this->categoriaService->actualizar($id, $request->validated());
        return $this->success(
            new CategoriaResource($categoria),
            'Categoría actualizada exitosamente'
        );
    }

    public function destroy(int $id): JsonResponse
    {
        $this->categoriaService->eliminar($id);
        return $this->success(null, 'Categoría eliminada exitosamente');
    }
}
