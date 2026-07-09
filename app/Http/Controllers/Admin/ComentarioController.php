<?php

/**
 * ===========================================================
 * Archivo: ComentarioController.php
 * ===========================================================
 *
 * Descripción:
 * Controlador para la moderación de comentarios realizada
 * por administradores.
 *
 * Responsabilidad:
 * Gestionar el flujo de aprobación/rechazo de comentarios
 * y actualizar el rating promedio del lugar asociado.
 *
 * Endpoints:
 * - GET    /api/admin/comentarios/pendientes   -> Lista pendientes
 * - POST   /api/admin/comentarios/{id}/aprobar -> Aprueba uno
 * - POST   /api/admin/comentarios/{id}/rechazar-> Rechaza uno
 * - DELETE /api/admin/comentarios/{id}         -> Elimina uno
 *
 * Modelo:
 * - App\Models\Comentario
 *
 * Uso en la aplicación:
 * Consumido por el panel de administración del frontend
 * para moderar los comentarios de los usuarios.
 */

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Comentario;
use App\Http\Resources\Turismo\ComentarioResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ComentarioController extends Controller
{
    public function pendientes(): JsonResponse
    {
        $comentarios = Comentario::with(['usuario', 'lugar'])
            ->where('estado', 'pendiente')
            ->latest()
            ->get();
        return $this->success(ComentarioResource::collection($comentarios));
    }

    public function aprobar(int $id): JsonResponse
    {
        $comentario = Comentario::findOrFail($id);
        $comentario->update(['estado' => 'aprobado']);

        $lugarService = app(\App\Services\Turismo\LugarService::class);
        $lugarService->actualizarRatingPromedio($comentario->lugar_id);

        return $this->success(null, 'Comentario aprobado');
    }

    public function rechazar(int $id): JsonResponse
    {
        $comentario = Comentario::findOrFail($id);
        $lugarId = $comentario->lugar_id;
        $comentario->update(['estado' => 'rechazado']);

        $lugarService = app(\App\Services\Turismo\LugarService::class);
        $lugarService->actualizarRatingPromedio($lugarId);

        return $this->success(null, 'Comentario rechazado');
    }

    public function destroy(int $id): JsonResponse
    {
        $comentario = Comentario::findOrFail($id);
        $lugarId = $comentario->lugar_id;
        $comentario->delete();

        $lugarService = app(\App\Services\Turismo\LugarService::class);
        $lugarService->actualizarRatingPromedio($lugarId);

        return $this->success(null, 'Comentario eliminado');
    }
}
