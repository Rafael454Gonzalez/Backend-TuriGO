<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Role extends Model
{
    use HasFactory;

    protected $table = 'roles';

    protected $fillable = ['nombre', 'slug', 'permisos'];

    protected function casts(): array
    {
        return ['permisos' => 'array'];
    }

    public function usuarios(): HasMany
    {
        return $this->hasMany(User::class, 'role_id');
    }

    public function tienePermiso(string $permiso): bool
    {
        $permisos = $this->permisos ?? [];
        foreach ($permisos as $p) {
            if (str_contains($p, '*')) {
                $pattern = '/^' . str_replace('\\*', '.*', preg_quote($p, '/')) . '$/';
                if (preg_match($pattern, $permiso)) return true;
            }
            if ($p === $permiso) return true;
        }
        return false;
    }
}
