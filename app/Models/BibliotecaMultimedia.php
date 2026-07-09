<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphToMany;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class BibliotecaMultimedia extends Model
{
    use HasFactory;

    protected $table = 'biblioteca_multimedia';

    protected $fillable = [
        'uuid', 'nombre', 'slug', 'tipo', 'libreria', 'valor',
        'archivo', 'url', 'metadata', 'thumbnail', 'alt_text',
        'activo', 'activo_desde', 'activo_hasta', 'orden',
        'descripcion', 'tags', 'usuario_id',
    ];

    protected $appends = ['url'];

    protected function casts(): array
    {
        return [
            'metadata' => 'array',
            'tags' => 'array',
            'activo' => 'boolean',
            'activo_desde' => 'datetime',
            'activo_hasta' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function ($model) {
            $model->uuid = (string) Str::uuid();
            if (!$model->slug) {
                $model->slug = Str::slug($model->nombre) . '-' . Str::random(6);
            }
        });
    }

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function getUrlAttribute(): string
    {
        if ($this->archivo) {
            return Storage::disk(config('app.media_disk', 'public'))->url($this->archivo);
        }
        return $this->valor ?? '';
    }

    public function scopeActivos($query)
    {
        return $query->where('activo', true)
            ->where(function ($q) {
                $q->whereNull('activo_desde')->orWhere('activo_desde', '<=', now());
            })
            ->where(function ($q) {
                $q->whereNull('activo_hasta')->orWhere('activo_hasta', '>=', now());
            });
    }

    public function scopePorTipo($query, string $tipo)
    {
        return $query->where('tipo', $tipo);
    }

    public function scopeConTag($query, string $tag)
    {
        return $query->whereJsonContains('tags', $tag);
    }
}
