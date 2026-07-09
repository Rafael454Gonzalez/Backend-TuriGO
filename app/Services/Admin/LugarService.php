<?php

/**
 * ===========================================================
 * Archivo: LugarService.php (Admin)
 * ===========================================================
 *
 * Descripción:
 * Servicio para la administración de lugares turísticos desde
 * el panel de administración. Proporciona operaciones CRUD,
 * filtrado por tipo/categoría/subcategoría/estado, y la
 * funcionalidad para alternar el estado activo/inactivo.
 *
 * Responsabilidad:
 * Gestionar el ciclo de vida de los lugares desde el backend
 * administrativo, incluyendo la manipulación de fotos y el
 * control de visibilidad (activo/inactivo).
 *
 * Relación con otros archivos:
 * - Modelos: App\Models\Lugar
 * - Controladores: Admin\LugarController
 * - Otros: Illuminate\Support\Facades\Storage
 *
 * Visible para el usuario:
 * No. Es un servicio interno del panel de administración.
 */

namespace App\Services\Admin;

use App\Models\Lugar;
use Illuminate\Support\Facades\Storage;

class LugarService
{
    public function listar(array $filtros = [])
    {
        $query = Lugar::with(['categoria', 'subcategoria']);

        if (!empty($filtros['tipo'])) {
            $query->where('tipo', $filtros['tipo']);
        }

        if (!empty($filtros['categoria_id'])) {
            $query->where('categoria_id', $filtros['categoria_id']);
        }

        if (!empty($filtros['subcategoria_id'])) {
            $query->where('subcategoria_id', $filtros['subcategoria_id']);
        }

        if (isset($filtros['activo'])) {
            $query->where('activo', $filtros['activo']);
        }

        return $query->orderBy('nombre')->get();
    }

    public function obtener(int $id): Lugar
    {
        return Lugar::with(['categoria', 'subcategoria', 'comentarios.usuario'])->findOrFail($id);
    }

    public function crear(array $data): Lugar
    {
        return Lugar::create($data);
    }

    public function actualizar(int $id, array $data): Lugar
    {
        $lugar = Lugar::findOrFail($id);
        $lugar->update($data);
        return $lugar->fresh();
    }

    public function eliminar(int $id): void
    {
        $lugar = Lugar::findOrFail($id);
        $lugar->delete();
    }

    public function alternarEstado(int $id): Lugar
    {
        $lugar = Lugar::findOrFail($id);
        $lugar->update(['activo' => !$lugar->activo]);
        return $lugar->fresh();
    }
}
