<?php

namespace App\Repositories;

use App\Models\Configuracion;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

class ConfiguracionRepository
{
    public function getByGrupo(string $grupo, string $locale = 'es'): Collection
    {
        return Configuracion::where('grupo', $grupo)
            ->where('locale', $locale)
            ->where('activo', true)
            ->orderBy('clave')
            ->get();
    }

    public function getByClave(string $clave): ?Configuracion
    {
        return Configuracion::where('clave', $clave)->first();
    }

    public function search(string $term): Collection
    {
        return Configuracion::where('activo', true)
            ->where(function ($query) use ($term) {
                $query->where('grupo', 'like', "%{$term}%")
                    ->orWhere('clave', 'like', "%{$term}%")
                    ->orWhere('descripcion', 'like', "%{$term}%");
            })
            ->orderBy('grupo')
            ->orderBy('clave')
            ->get();
    }

    public function paginate(array $filtros = []): LengthAwarePaginator
    {
        $query = Configuracion::query();

        if (!empty($filtros['grupo'])) {
            $query->where('grupo', $filtros['grupo']);
        }

        if (!empty($filtros['locale'])) {
            $query->where('locale', $filtros['locale']);
        }

        if (!empty($filtros['search'])) {
            $search = $filtros['search'];
            $query->where(function ($q) use ($search) {
                $q->where('grupo', 'like', "%{$search}%")
                    ->orWhere('clave', 'like', "%{$search}%")
                    ->orWhere('descripcion', 'like', "%{$search}%");
            });
        }

        if (isset($filtros['activo'])) {
            $query->where('activo', $filtros['activo']);
        }

        $sortBy = $filtros['sort_by'] ?? 'grupo';
        $sortDir = $filtros['sort_dir'] ?? 'asc';
        $query->orderBy($sortBy, $sortDir);

        $perPage = $filtros['per_page'] ?? 20;
        return $query->paginate($perPage);
    }
}
