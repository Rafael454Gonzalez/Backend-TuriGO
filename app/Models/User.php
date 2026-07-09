<?php
/**
 * Modelo User — Usuarios del sistema TuriGo
 *
 * Descripción:
 * Gestiona la autenticación, roles y datos personales de los usuarios
 * (administradores y clientes) de la plataforma TuriGo.
 *
 * Responsabilidad:
 * - Autenticación mediante Laravel Sanctum (API tokens).
 * - Definición de roles (admin/usuario).
 * - Relación con comentarios y favoritos del usuario.
 *
 * Tablas que modifica:
 * - `users` (campos personalizados: nombres, usuario, rol, ubicación, foto, etc.)
 *
 * Columnas principales:
 * - id, nombres, usuario, correo, password, telefono, rol, fecha_registro,
 *   latitud, longitud, ubicacion, foto, activo
 *
 * Relaciones:
 * - HasMany con Comentario (como autor del comentario).
 * - HasMany con Favorito (lista de lugares favoritos del usuario).
 */

namespace App\Models;

use App\Models\Role;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, HasApiTokens, Notifiable;

    protected $fillable = [
        'nombres',
        'usuario',
        'correo',
        'password',
        'telefono',
        'rol',
        'fecha_registro',
        'latitud',
        'longitud',
        'ubicacion',
        'foto',
        'activo',
        'role_id',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'fecha_registro' => 'datetime',
            'password' => 'hashed',
            'latitud' => 'float',
            'longitud' => 'float',
            'activo' => 'boolean',
        ];
    }

    public function comentarios(): HasMany
    {
        return $this->hasMany(Comentario::class, 'usuario_id');
    }

    public function favoritos(): HasMany
    {
        return $this->hasMany(Favorito::class, 'usuario_id');
    }

    public function role(): BelongsTo
    {
        return $this->belongsTo(Role::class);
    }

    public function hasPermission(string $permission): bool
    {
        return $this->role && $this->role->tienePermiso($permission);
    }

    public function isAdmin(): bool
    {
        return $this->role && $this->role->slug === 'administrador_general';
    }

    public function esAdmin(): bool
    {
        return $this->rol === 'admin';
    }
}
