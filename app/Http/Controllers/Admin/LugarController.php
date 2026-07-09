<?php

/**
 * ===========================================================
 * Archivo: LugarController.php (Admin)
 * ===========================================================
 *
 * Descripción:
 * Controlador para la administración de lugares turísticos.
 * Permite crear, editar, eliminar y cambiar el estado de
 * lugares (activar/desactivar).
 *
 * Responsabilidad:
 * CRUD completo de lugares con filtros por tipo, categoría,
 * subcategoría y estado activo.
 *
 * Endpoints:
 * - GET    /api/admin/lugares                -> Lista todos
 * - GET    /api/admin/lugares/{id}           -> Muestra uno
 * - POST   /api/admin/lugares                -> Crea uno nuevo
 * - PUT    /api/admin/lugares/{id}           -> Actualiza
 * - DELETE /api/admin/lugares/{id}           -> Elimina
 * - POST   /api/admin/lugares/{id}/toggle-status -> Cambia estado
 *
 * Modelo:
 * - App\Models\Lugar
 *
 * Uso en la aplicación:
 * Consumido por el panel de administración del frontend,
 * pantalla de gestión de lugares.
 */

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreLugarRequest;
use App\Http\Requests\Admin\UpdateLugarRequest;
use App\Http\Resources\Admin\LugarResource;
use App\Services\Admin\LugarService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class LugarController extends Controller
{
    public function __construct(
        private readonly LugarService $lugarService
    ) {}

    public function index(Request $request): JsonResponse
    {
        $lugares = $this->lugarService->listar(
            $request->only('tipo', 'categoria_id', 'subcategoria_id', 'activo')
        );
        return $this->success(LugarResource::collection($lugares));
    }

    public function show(int $id): JsonResponse
    {
        $lugar = $this->lugarService->obtener($id);
        return $this->success(new LugarResource($lugar));
    }

    public function store(StoreLugarRequest $request): JsonResponse
    {
        $lugar = $this->lugarService->crear($request->validated());
        return $this->success(
            new LugarResource($lugar),
            'Lugar creado exitosamente',
            201
        );
    }

    public function update(UpdateLugarRequest $request, int $id): JsonResponse
    {
        $lugar = $this->lugarService->actualizar($id, $request->validated());
        return $this->success(
            new LugarResource($lugar),
            'Lugar actualizado exitosamente'
        );
    }

    public function destroy(int $id): JsonResponse
    {
        $this->lugarService->eliminar($id);
        return $this->success(null, 'Lugar eliminado exitosamente');
    }

    public function toggleStatus(int $id): JsonResponse
    {
        $lugar = $this->lugarService->alternarEstado($id);
        return $this->success(
            new LugarResource($lugar),
            'Estado del lugar actualizado'
        );
    }
}
