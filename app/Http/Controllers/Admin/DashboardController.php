<?php

/**
 * ===========================================================
 * Archivo: DashboardController.php
 * ===========================================================
 *
 * Descripción:
 * Controlador que proporciona estadísticas generales del
 * sistema para el panel de administración.
 *
 * Responsabilidad:
 * Recopilar y devolver métricas como total de usuarios,
 * lugares, categorías, subcategorías y comentarios pendientes.
 *
 * Endpoint:
 * - GET /api/admin/dashboard
 *
 * Uso en la aplicación:
 * Consumido por la pantalla Dashboard del panel administrador
 * en el frontend móvil.
 */

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Categoria;
use App\Models\Comentario;
use App\Models\Lugar;
use App\Models\Subcategoria;
use App\Models\User;
use Illuminate\Http\JsonResponse;

class DashboardController extends Controller
{
    public function index(): JsonResponse
    {
        $data = [
            'total_usuarios' => User::count(),
            'total_lugares' => Lugar::count(),
            'total_categorias' => Categoria::count(),
            'total_subcategorias' => Subcategoria::count(),
            'comentarios_pendientes' => Comentario::where('estado', 'pendiente')->count(),
            'ultimos_lugares' => Lugar::with('categoria')
                ->latest()
                ->take(5)
                ->get(),
            'lugares_por_tipo' => Lugar::selectRaw('tipo, count(*) as total')
                ->groupBy('tipo')
                ->pluck('total', 'tipo'),
        ];

        return $this->success($data);
    }
}
