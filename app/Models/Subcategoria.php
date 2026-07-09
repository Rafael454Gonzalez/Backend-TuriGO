<?php
/**
 * Modelo Subcategoria — Subcategorías de lugares turísticos
 *
 * Descripción:
 * Representa una subdivisión dentro de una categoría (ej. Playas, Montañas,
 * Hoteles de Lujo, Mariscos). Permite una clasificación más granular.
 *
 * Responsabilidad:
 * - Vincularse a una categoría padre mediante clave foránea.
 * - Agrupar lugares dentro de una subcategoría específica.
 *
 * Tablas que modifica:
 * - `subcategorias`
 *
 * Columnas principales:
 * - id, nombre, tipo, descripcion, icono, categoria_id, activa
 *
 * Relaciones:
 * - BelongsTo con Categoria (categoría padre).
 * - HasMany con Lugar (lugares que pertenecen a esta subcategoría).
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Subcategoria extends Model
{
    use HasFactory;

    protected $fillable = [
        'nombre',
        'tipo',
        'descripcion',
        'icono',
        'categoria_id',
        'activa',
    ];

    protected function casts(): array
    {
        return [
            'activa' => 'boolean',
        ];
    }

    public function categoria(): BelongsTo
    {
        return $this->belongsTo(Categoria::class);
    }

    public function lugares(): HasMany
    {
        return $this->hasMany(Lugar::class);
    }

    public function multimedia()
    {
        return $this->morphMany(MediaMorph::class, 'model');
    }

    public function getRecursoIconoAttribute(): ?BibliotecaMultimedia
    {
        return MediaMorph::obtenerRecurso(static::class, $this->id, 'icono');
    }
}
