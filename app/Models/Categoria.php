<?php
/**
 * Modelo Categoria — Categorías de lugares turísticos
 *
 * Descripción:
 * Representa las categorías principales de la aplicación (Zonas Turísticas,
 * Hoteles, Restaurantes). Es el nivel superior de la jerarquía de clasificación.
 *
 * Responsabilidad:
 * - Agrupar lugares por tipo general (zona, hotel, restaurante).
 * - Relacionarse con sus subcategorías y lugares asociados.
 *
 * Tablas que modifica:
 * - `categorias`
 *
 * Columnas principales:
 * - id, nombre, tipo, descripcion, icono, activa
 *
 * Relaciones:
 * - HasMany con Subcategoria (subcategorías hijas).
 * - HasMany con Lugar (lugares que pertenecen directamente a esta categoría).
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Categoria extends Model
{
    use HasFactory;

    protected $fillable = [
        'nombre',
        'tipo',
        'descripcion',
        'icono',
        'activa',
    ];

    protected function casts(): array
    {
        return [
            'activa' => 'boolean',
        ];
    }

    public function subcategorias(): HasMany
    {
        return $this->hasMany(Subcategoria::class);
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
