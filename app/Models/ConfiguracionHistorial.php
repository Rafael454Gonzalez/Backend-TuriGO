<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ConfiguracionHistorial extends Model
{
    use HasFactory;

    protected $table = 'configuracion_historial';

    public $timestamps = false;

    protected $fillable = [
        'configuracion_id', 'grupo', 'clave',
        'valor_anterior', 'valor_nuevo', 'usuario_id',
        'ip_address', 'user_agent', 'version', 'descripcion',
    ];

    protected function casts(): array
    {
        return [
            'valor_anterior' => 'array',
            'valor_nuevo' => 'array',
            'created_at' => 'datetime',
        ];
    }

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function configuracion(): BelongsTo
    {
        return $this->belongsTo(Configuracion::class);
    }
}
