<?php
/**
 * Modelo Comentario — Comentarios y valoraciones de lugares
 *
 * Descripción:
 * Almacena las reseñas y puntuaciones que los usuarios realizan sobre
 * los lugares turísticos. Los comentarios pasan por un flujo de moderación.
 *
 * Responsabilidad:
 * - Asociar un comentario a un usuario y a un lugar.
 * - Registrar la calificación numérica (rating) del lugar.
 * - Gestionar el estado de moderación (pendiente, aprobado, rechazado).
 *
 * Tablas que modifica:
 * - `comentarios`
 *
 * Columnas principales:
 * - id, usuario_id, lugar_id, comentario, rating, estado
 *
 * Relaciones:
 * - BelongsTo con User (usuario autor del comentario).
 * - BelongsTo con Lugar (lugar al que pertenece la reseña).
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Comentario extends Model
{
    use HasFactory;

    protected $fillable = [
        'usuario_id',
        'lugar_id',
        'comentario',
        'rating',
        'estado',
    ];

    protected function casts(): array
    {
        return [
            'rating' => 'integer',
        ];
    }

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(User::class, 'usuario_id');
    }

    public function lugar(): BelongsTo
    {
        return $this->belongsTo(Lugar::class);
    }
}
