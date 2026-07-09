<?php

/**
 * Recurso de usuario autenticado / perfil (Auth).
 *
 * Descripción:
 *   Transforma la entidad User en un array JSON con los campos relevantes
 *   para el frontend, incluyendo un indicador booleano de si el usuario es
 *   administrador.
 *
 * Responsabilidad:
 *   - Exponer los datos públicos del usuario (nombres, correo, rol, foto,
 *     ubicación, fechas).
 *   - Calcular y agregar el campo virtual "es_admin" mediante el método
 *     esAdmin() del modelo.
 *
 * Datos que devuelve:
 *   id, nombres, usuario, correo, telefono, rol, fecha_registro,
 *   latitud, longitud, ubicacion, foto, activo, es_admin,
 *   created_at, updated_at.
 *
 * Relación con otros archivos:
 *   - Devuelto por AuthController@me, AuthController@login,
 *     AuthController@register.
 *   - Referenciado por Turismo\ComentarioResource para anidar el usuario
 *     que hizo un comentario.
 *
 * Visible para el usuario:
 *   Sí, es la representación principal del perfil de usuario.
 */

namespace App\Http\Resources\Auth;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'nombres' => $this->nombres,
            'usuario' => $this->usuario,
            'correo' => $this->correo,
            'telefono' => $this->telefono,
            'rol' => $this->rol,
            'fecha_registro' => $this->fecha_registro?->format('Y-m-d H:i:s'),
            'latitud' => $this->latitud,
            'longitud' => $this->longitud,
            'ubicacion' => $this->ubicacion,
            'foto' => $this->foto,
            'activo' => $this->activo,
            'es_admin' => $this->esAdmin(),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
