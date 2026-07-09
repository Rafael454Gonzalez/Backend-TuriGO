<?php

/**
 * Recurso de Dashboard (Admin).
 *
 * Descripción:
 *   Envoltorio vacío que extiende JsonResource. Está diseñado para ser
 *   poblado con métricas agregadas (totales de usuarios, lugares,
 *   comentarios, etc.) en el controlador del dashboard.
 *
 * Responsabilidad:
 *   - Servir como punto de extensión para que el controlador
 *     DashboardController inyecte las estadísticas personalizadas.
 *
 * Datos que devuelve:
 *   Depende de cómo se construya la instancia en el controlador.
 *   Actualmente devuelve un array vacío si no se personaliza.
 *
 * Relación con otros archivos:
 *   - Devuelto por Admin\DashboardController@index.
 *
 * Visible para el usuario:
 *   Solo administradores.
 */

namespace App\Http\Resources\Admin;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class DashboardResource extends JsonResource {}
