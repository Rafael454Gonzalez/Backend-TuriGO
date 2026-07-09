<?php

/**
 * ===========================================================
 * Archivo: FavoritoController.php
 * ===========================================================
 *
 * Descripción:
 * Controlador para la gestión de favoritos del usuario
 * autenticado.
 *
 * Responsabilidad:
 * Permitir al usuario agregar o quitar lugares de su lista
 * de favoritos, consultar si un lugar es favorito y obtener
 * la lista completa de favoritos.
 *
 * Endpoints:
 * - GET  /api/favoritos              -> Lista favoritos
 * - POST /api/favoritos/{id}/toggle  -> Agrega/Quita favorito
 * - GET  /api/favoritos/{id}/check   -> Verifica si es favorito
 *
 * Uso en la aplicación:
 * Consumido por la pantalla Favoritos del frontend móvil
 * y por la funcionalidad de marcar/desmarcar favoritos
 * en las pantallas de listado y detalle de lugares.
 */

namespace App\Http\Controllers\Cliente;

use App\Http\Controllers\Controller;
use App\Http\Resources\Turismo\LugarResource;
use App\Services\Cliente\FavoritoService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class FavoritoController extends Controller
{
    public function __construct(
        private readonly FavoritoService $favoritoService
    ) {}

    public function index(Request $request): JsonResponse
    {
        $favoritos = $this->favoritoService->listar($request->user()->id);
        $lugares = $favoritos->pluck('lugar');
        return $this->success(LugarResource::collection($lugares));
    }

    public function toggle(Request $request, int $lugarId): JsonResponse
    {
        $result = $this->favoritoService->toggle(
            $request->user()->id,
            $lugarId
        );
        return $this->success($result, $result['message']);
    }

    public function check(Request $request, int $lugarId): JsonResponse
    {
        $esFavorito = $this->favoritoService->esFavorito(
            $request->user()->id,
            $lugarId
        );
        return $this->success(['favorito' => $esFavorito]);
    }
}
