<?php

/**
 * ===========================================================
 * Archivo: LugarService.php (Turismo)
 * ===========================================================
 *
 * Descripción:
 * Servicio público para la consulta de lugares turísticos
 * orientado al lado del cliente (usuario final). Proporciona
 * listado por tipo con filtros, detalle de lugar, listado de
 * categorías activas, gestión de comentarios y actualización
 * del rating promedio.
 *
 * Responsabilidad:
 * Proveer los datos de lugares turísticos filtrados y formateados
 * para consumo del frontend, gestionar la creación de comentarios
 * de usuarios y mantener actualizado el rating promedio de cada lugar.
 *
 * Relación con otros archivos:
 * - Modelos: App\Models\Lugar, App\Models\Categoria, App\Models\Comentario
 * - Controladores: Turismo\LugarController, Admin\ComentarioController
 *
 * Visible para el usuario:
 * No directamente, pero sus datos son consumidos por los endpoints
 * públicos de turismo que sí son visibles para el usuario final.
 */

namespace App\Services\Turismo;

use App\Models\Categoria;
use App\Models\Comentario;
use App\Models\Lugar;

class LugarService
{
    public function listarPorTipo(string $tipo, array $filtros = [])
    {
        $query = Lugar::with(['categoria', 'subcategoria'])
            ->where('tipo', $tipo)
            ->where('activo', true);

        if (!empty($filtros['categoria_id'])) {
            $query->where('categoria_id', $filtros['categoria_id']);
        }

        if (!empty($filtros['subcategoria_id'])) {
            $query->where('subcategoria_id', $filtros['subcategoria_id']);
        }

        if (!empty($filtros['search'])) {
            $query->where(function ($q) use ($filtros) {
                $search = strtolower($filtros['search']);
                $q->whereRaw('LOWER(nombre) LIKE ?', ["%{$search}%"])
                  ->orWhereRaw('LOWER(descripcion) LIKE ?', ["%{$search}%"]);
            });
        }

        return $query->orderBy('rating_promedio', 'desc')->get();
    }

    public function obtenerDetalle(int $id): Lugar
    {
        return Lugar::with([
            'categoria',
            'subcategoria',
            'comentarios' => function ($q) {
                $q->where('estado', 'aprobado')->with('usuario');
            },
        ])->findOrFail($id);
    }

    public function listarCategorias(string $tipo = null)
    {
        $query = Categoria::where('activa', true);
        if ($tipo) {
            $query->where('tipo', $tipo);
        }
        return $query->with('subcategorias')->orderBy('nombre')->get();
    }

    public function agregarComentario(array $data): Comentario
    {
        $comentario = Comentario::create([
            'usuario_id' => $data['usuario_id'],
            'lugar_id' => $data['lugar_id'],
            'comentario' => $data['comentario'],
            'rating' => $data['rating'],
            'estado' => 'pendiente',
        ]);

        $this->actualizarRatingPromedio($data['lugar_id']);

        return $comentario->load('usuario');
    }

    public function actualizarRatingPromedio(int $lugarId): void
    {
        $promedio = Comentario::where('lugar_id', $lugarId)
            ->whereIn('estado', ['aprobado', 'pendiente'])
            ->avg('rating');

        Lugar::where('id', $lugarId)->update([
            'rating_promedio' => round($promedio ?? 0, 2),
        ]);
    }
}
