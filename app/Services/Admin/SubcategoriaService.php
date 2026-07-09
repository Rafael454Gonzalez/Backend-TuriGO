<?php

/**
 * ===========================================================
 * Archivo: SubcategoriaService.php
 * ===========================================================
 *
 * Descripción:
 * Servicio para la administración de subcategorías asociadas
 * a las categorías de lugares turísticos. Proporciona
 * operaciones CRUD y listados filtrados por categoría y tipo.
 *
 * Responsabilidad:
 * Gestionar el ciclo de vida de las subcategorías, manteniendo
 * la integridad referencial con su categoría padre y aplicando
 * las reglas de negocio del submódulo de subcategorías.
 *
 * Relación con otros archivos:
 * - Modelos: App\Models\Subcategoria
 * - Controladores: Admin\SubcategoriaController
 *
 * Visible para el usuario:
 * No. Es un servicio interno del panel de administración.
 */

namespace App\Services\Admin;

use App\Models\Subcategoria;

class SubcategoriaService
{
    public function listar(array $filtros = [])
    {
        $query = Subcategoria::with('categoria');

        if (!empty($filtros['categoria_id'])) {
            $query->where('categoria_id', $filtros['categoria_id']);
        }

        if (!empty($filtros['tipo'])) {
            $query->where('tipo', $filtros['tipo']);
        }

        return $query->withCount('lugares')->orderBy('nombre')->get();
    }

    public function obtener(int $id): Subcategoria
    {
        return Subcategoria::with(['categoria', 'lugares'])->findOrFail($id);
    }

    public function crear(array $data): Subcategoria
    {
        return Subcategoria::create($data);
    }

    public function actualizar(int $id, array $data): Subcategoria
    {
        $subcategoria = Subcategoria::findOrFail($id);
        $subcategoria->update($data);
        return $subcategoria->fresh();
    }

    public function eliminar(int $id): void
    {
        $subcategoria = Subcategoria::findOrFail($id);
        $subcategoria->delete();
    }
}
