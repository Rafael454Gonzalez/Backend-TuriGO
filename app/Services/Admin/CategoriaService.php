<?php

/**
 * ===========================================================
 * Archivo: CategoriaService.php
 * ===========================================================
 *
 * Descripción:
 * Servicio para la administración de categorías de lugares
 * turísticos (hospedaje, restaurante, turismo). Proporciona
 * operaciones CRUD completas y listados con filtros por tipo
 * y estado activo.
 *
 * Responsabilidad:
 * Gestionar el ciclo de vida de las categorías, incluyendo la
 * creación, consulta, actualización y eliminación. Centraliza
 * las reglas de negocio del módulo de categorías.
 *
 * Relación con otros archivos:
 * - Modelos: App\Models\Categoria, App\Models\Lugar, App\Models\Subcategoria
 * - Controladores: Admin\CategoriaController
 *
 * Visible para el usuario:
 * No. Es un servicio interno del panel de administración.
 */

namespace App\Services\Admin;

use App\Models\Categoria;
use App\Models\Lugar;
use App\Models\Subcategoria;

class CategoriaService
{
    public function listar(array $filtros = [])
    {
        $query = Categoria::query();

        if (!empty($filtros['tipo'])) {
            $query->where('tipo', $filtros['tipo']);
        }

        if (isset($filtros['activa'])) {
            $query->where('activa', $filtros['activa']);
        }

        return $query->withCount('subcategorias')->withCount('lugares')->orderBy('nombre')->get();
    }

    public function obtener(int $id): Categoria
    {
        return Categoria::with(['subcategorias', 'lugares'])->findOrFail($id);
    }

    public function crear(array $data): Categoria
    {
        return Categoria::create($data);
    }

    public function actualizar(int $id, array $data): Categoria
    {
        $categoria = Categoria::findOrFail($id);
        $categoria->update($data);
        return $categoria->fresh();
    }

    public function eliminar(int $id): void
    {
        $categoria = Categoria::findOrFail($id);
        $categoria->delete();
    }
}
