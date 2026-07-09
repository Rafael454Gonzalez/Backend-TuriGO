<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class MediaMorph extends Model
{
    use HasFactory;

    protected $table = 'media_morph';

    protected $fillable = [
        'multimedia_id', 'model_type', 'model_id', 'role',
    ];

    public function multimedia()
    {
        return $this->belongsTo(BibliotecaMultimedia::class, 'multimedia_id');
    }

    public function model(): MorphTo
    {
        return $this->morphTo();
    }

    public static function asociar(int $multimediaId, string $modelType, int $modelId, string $role): self
    {
        return static::updateOrCreate(
            ['multimedia_id' => $multimediaId, 'model_type' => $modelType, 'model_id' => $modelId, 'role' => $role],
            ['multimedia_id' => $multimediaId]
        );
    }

    public static function obtenerRecurso(string $modelType, int $modelId, string $role): ?BibliotecaMultimedia
    {
        return static::where('model_type', $modelType)
            ->where('model_id', $modelId)
            ->where('role', $role)
            ->first()
            ?->multimedia;
    }
}
