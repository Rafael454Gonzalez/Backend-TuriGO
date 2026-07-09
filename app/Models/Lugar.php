<?php
/**
 * Modelo Lugar — Lugares turísticos
 *
 * Descripción:
 * Almacena la información detallada de los puntos de interés turístico:
 * restaurantes, hoteles y zonas turísticas del aplicativo TuriGo.
 *
 * Responsabilidad:
 * - Contener datos geoespaciales (lat, lng) y de contacto.
 * - Mantener el rating promedio calculado a partir de comentarios.
 * - Almacenar múltiples fotos en formato JSON.
 *
 * Tablas que modifica:
 * - `lugares`
 *
 * Columnas principales:
 * - id, nombre, descripcion, direccion, telefono, horario, categoria_id,
 *   subcategoria_id, tipo, lat, lng, rating_promedio, fotos (JSON), activo
 *
 * Relaciones:
 * - BelongsTo con Categoria (categoría principal).
 * - BelongsTo con Subcategoria (subcategoría a la que pertenece).
 * - HasMany con Comentario (opiniones de usuarios sobre el lugar).
 * - HasMany con Favorito (marcaciones de favoritos de usuarios).
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Lugar extends Model
{
    use HasFactory;

    protected $table = 'lugares';

    protected $fillable = [
        'nombre',
        'descripcion',
        'direccion',
        'telefono',
        'horario',
        'categoria_id',
        'subcategoria_id',
        'tipo',
        'lat',
        'lng',
        'rating_promedio',
        'fotos',
        'activo',
    ];

    protected function casts(): array
    {
        return [
            'lat' => 'float',
            'lng' => 'float',
            'rating_promedio' => 'float',
            'fotos' => 'array',
            'activo' => 'boolean',
        ];
    }

    public function categoria(): BelongsTo
    {
        return $this->belongsTo(Categoria::class);
    }

    public function subcategoria(): BelongsTo
    {
        return $this->belongsTo(Subcategoria::class);
    }

    public function comentarios(): HasMany
    {
        return $this->hasMany(Comentario::class);
    }

    public function favoritos(): HasMany
    {
        return $this->hasMany(Favorito::class);
    }
}
