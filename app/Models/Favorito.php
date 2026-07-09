<?php
/**
 * Modelo Favorito — Lugares favoritos de los usuarios
 *
 * Descripción:
 * Permite a los usuarios marcar lugares como favoritos para acceder
 * rápidamente a ellos. Implementa una relación muchos a muchos
 * entre usuarios y lugares mediante una tabla pivote.
 *
 * Responsabilidad:
 * - Vincular un usuario con un lugar como favorito.
 * - Garantizar unicidad por par (usuario_id, lugar_id).
 *
 * Tablas que modifica:
 * - `favoritos`
 *
 * Columnas principales:
 * - id, usuario_id, lugar_id
 *
 * Relaciones:
 * - BelongsTo con User (usuario que marcó el favorito).
 * - BelongsTo con Lugar (lugar marcado como favorito).
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Favorito extends Model
{
    use HasFactory;

    protected $fillable = [
        'usuario_id',
        'lugar_id',
    ];

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(User::class, 'usuario_id');
    }

    public function lugar(): BelongsTo
    {
        return $this->belongsTo(Lugar::class);
    }
}
