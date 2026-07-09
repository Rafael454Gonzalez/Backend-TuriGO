<?php

/**
 * ===========================================================
 * Archivo: FavoritoService.php
 * ===========================================================
 *
 * Descripción:
 * Servicio para la gestión de lugares favoritos de los usuarios.
 * Proporciona funcionalidades para listar favoritos, agregar/
 * eliminar (toggle) y verificar si un lugar es favorito.
 *
 * Responsabilidad:
 * Gestionar la relación muchos a muchos entre usuarios y lugares
 * a través de la tabla de favoritos, permitiendo a cada usuario
 * mantener una lista personalizada de lugares de interés.
 *
 * Relación con otros archivos:
 * - Modelos: App\Models\Favorito, App\Models\Lugar
 * - Controladores: Cliente\FavoritoController
 *
 * Visible para el usuario:
 * No directamente, pero es consumido por el controlador de
 * favoritos que expone endpoints protegidos para el usuario
 * autenticado.
 */

namespace App\Services\Cliente;

use App\Models\Favorito;
use App\Models\Lugar;

class FavoritoService
{
    public function listar(int $usuarioId)
    {
        return Favorito::with('lugar.categoria')
            ->where('usuario_id', $usuarioId)
            ->orderBy('created_at', 'desc')
            ->get();
    }

    public function toggle(int $usuarioId, int $lugarId): array
    {
        $favorito = Favorito::where('usuario_id', $usuarioId)
            ->where('lugar_id', $lugarId)
            ->first();

        if ($favorito) {
            $favorito->delete();
            return ['favorito' => false, 'message' => 'Eliminado de favoritos'];
        }

        Favorito::create([
            'usuario_id' => $usuarioId,
            'lugar_id' => $lugarId,
        ]);

        return ['favorito' => true, 'message' => 'Agregado a favoritos'];
    }

    public function esFavorito(int $usuarioId, int $lugarId): bool
    {
        return Favorito::where('usuario_id', $usuarioId)
            ->where('lugar_id', $lugarId)
            ->exists();
    }
}
