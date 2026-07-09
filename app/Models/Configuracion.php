<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Cache;

class Configuracion extends Model
{
    use HasFactory;

    protected $table = 'configuraciones';

    protected $fillable = [
        'grupo', 'clave', 'tipo', 'recurso_id', 'valor', 'locale', 'descripcion', 'activo',
    ];

    protected function casts(): array
    {
        return [
            'valor' => 'array',
            'activo' => 'boolean',
        ];
    }

    public function recurso(): BelongsTo
    {
        return $this->belongsTo(BibliotecaMultimedia::class, 'recurso_id');
    }

    public function getValorTipadoAttribute(): mixed
    {
        return match ($this->tipo) {
            'numero' => (float) ($this->valor['value'] ?? 0),
            'booleano' => (bool) ($this->valor['value'] ?? false),
            'recurso' => $this->recurso,
            'json' => (function () {
                $raw = $this->valor['value'] ?? $this->valor;
                if (is_string($raw)) {
                    $decoded = json_decode($raw, true);
                    return $decoded ?? $raw;
                }
                return $raw;
            })(),
            default => $this->valor['value'] ?? null,
        };
    }

    public static function obtener(string $clave, mixed $default = null): mixed
    {
        return Cache::remember("config.{$clave}", 3600, function () use ($clave, $default) {
            $config = static::where('clave', $clave)->first();
            return $config?->valor_tipado ?? $default;
        });
    }

    public static function grupo(string $grupo, string $locale = 'es'): array
    {
        return Cache::remember("config.grupo.{$grupo}.{$locale}", 3600, function () use ($grupo, $locale) {
            return static::where('grupo', $grupo)
                ->where('locale', $locale)
                ->where('activo', true)
                ->get()
                ->keyBy('clave')
                ->map->valor_tipado
                ->toArray();
        });
    }

    protected static function booted(): void
    {
        static::saved(function () {
            Cache::flush();
        });
        static::deleted(function () {
            Cache::flush();
        });
    }
}
