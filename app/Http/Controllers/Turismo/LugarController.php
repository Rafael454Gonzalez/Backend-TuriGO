<?php

/**
 * ===========================================================
 * Archivo: LugarController.php (Turismo)
 * ===========================================================
 *
 * Descripción:
 * Controlador público para la consulta de lugares turísticos,
 * categorías, clima y comentarios. No requiere autenticación
 * para operaciones de solo lectura.
 *
 * Responsabilidad:
 * Proveer endpoints públicos para que el frontend móvil
 * pueda navegar y explorar lugares turísticos.
 *
 * Endpoints públicos:
 * - GET /api/turismo/categorias            -> Lista categorías
 * - GET /api/turismo/clima                 -> Obtiene clima
 * - GET /api/turismo/{tipo}                -> Lugares por tipo
 * - GET /api/turismo/lugares/{id}          -> Detalle de lugar
 *
 * Endpoints autenticados:
 * - POST /api/turismo/lugares/{id}/comentarios -> Agrega comentario
 * - GET  /api/turismo/lugares/{id}/comentarios -> Lista comentarios
 *
 * Servicios:
 * - App\Services\Turismo\LugarService
 * - App\Services\Turismo\ClimaService
 *
 * Uso en la aplicación:
 * Consumido por las pantallas Zonas, Hoteles, Restaurantes,
 * Home (clima) y Detalle del Lugar en el frontend móvil.
 */

namespace App\Http\Controllers\Turismo;

use App\Http\Controllers\Controller;
use App\Http\Resources\Turismo\LugarResource;
use App\Http\Resources\Turismo\CategoriaResource;
use App\Http\Resources\Turismo\ComentarioResource;
use App\Services\Turismo\LugarService;
use App\Services\Turismo\ClimaService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class LugarController extends Controller
{
    public function __construct(
        private readonly LugarService $lugarService,
        private readonly ClimaService $climaService
    ) {}

    public function porTipo(string $tipo, Request $request): JsonResponse
    {
        $this->intentarAutenticar($request);

        $mapa = ['zonas' => 'zona', 'hoteles' => 'hotel', 'restaurantes' => 'restaurante'];
        $tipoDb = $mapa[$tipo] ?? $tipo;

        $lugares = $this->lugarService->listarPorTipo(
            $tipoDb,
            $request->only('categoria_id', 'subcategoria_id', 'search')
        );
        return $this->success(LugarResource::collection($lugares));
    }

    private function intentarAutenticar(Request $request): void
    {
        if ($token = $request->bearerToken()) {
            $accessToken = \Laravel\Sanctum\PersonalAccessToken::findToken($token);
            if ($accessToken) {
                auth()->setUser($accessToken->tokenable);
            }
        }
    }

    public function detalle(int $id, Request $request): JsonResponse
    {
        $this->intentarAutenticar($request);

        $lugar = $this->lugarService->obtenerDetalle($id);
        return $this->success(new LugarResource($lugar));
    }

    public function categorias(Request $request): JsonResponse
    {
        $mapa = ['zonas' => 'zona', 'hoteles' => 'hotel', 'restaurantes' => 'restaurante'];
        $tipoParam = $request->input('tipo');
        $tipoDb = $tipoParam ? ($mapa[$tipoParam] ?? $tipoParam) : null;

        $categorias = $this->lugarService->listarCategorias($tipoDb);
        return $this->success(CategoriaResource::collection($categorias));
    }

    public function clima(Request $request): JsonResponse
    {
        $request->validate([
            'lat' => 'required|numeric',
            'lng' => 'required|numeric',
        ]);

        $clima = $this->climaService->obtenerClima(
            $request->float('lat'),
            $request->float('lng')
        );

        return $this->success($clima);
    }

    public function comentarios(int $lugarId): JsonResponse
    {
        $lugar = $this->lugarService->obtenerDetalle($lugarId);
        return $this->success(
            ComentarioResource::collection($lugar->comentarios)
        );
    }

    public function agregarComentario(Request $request, int $lugarId): JsonResponse
    {
        $validated = $request->validate([
            'comentario' => 'required|string|max:1000',
            'rating' => 'required|integer|min:1|max:5',
        ]);

        $comentario = $this->lugarService->agregarComentario([
            'usuario_id' => $request->user()->id,
            'lugar_id' => $lugarId,
            'comentario' => $validated['comentario'],
            'rating' => $validated['rating'],
        ]);

        return $this->success(
            new ComentarioResource($comentario),
            'Comentario agregado exitosamente. Pendiente de aprobación.',
            201
        );
    }
}
