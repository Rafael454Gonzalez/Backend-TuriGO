<?php

namespace App\Repositories;

use App\Models\BibliotecaMultimedia;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

class BibliotecaRepository
{
    public function getAll(array $filtros = []): Collection
    {
        $query = BibliotecaMultimedia::query();

        if (!($filtros['incluir_inactivos'] ?? false)) {
            $query->where('activo', true);
        }

        if (!empty($filtros['tipo'])) {
            $query->porTipo($filtros['tipo']);
        }

        if (!empty($filtros['tag'])) {
            $query->conTag($filtros['tag']);
        }

        $sortBy = $filtros['sort_by'] ?? 'orden';
        $sortDir = $filtros['sort_dir'] ?? 'asc';
        $query->orderBy($sortBy, $sortDir);

        return $query->get();
    }

    public function getById(int $id): ?BibliotecaMultimedia
    {
        return BibliotecaMultimedia::find($id);
    }

    public function getBySlug(string $slug): ?BibliotecaMultimedia
    {
        return BibliotecaMultimedia::where('slug', $slug)->where('activo', true)->first();
    }

    public function getByTipo(string $tipo): Collection
    {
        return BibliotecaMultimedia::activos()->porTipo($tipo)->orderBy('orden')->get();
    }

    public function getByTag(string $tag): Collection
    {
        return BibliotecaMultimedia::activos()->conTag($tag)->orderBy('orden')->get();
    }

    public function search(string $term): Collection
    {
        return BibliotecaMultimedia::where('activo', true)
            ->where(function ($query) use ($term) {
                $query->where('nombre', 'like', "%{$term}%")
                    ->orWhere('descripcion', 'like', "%{$term}%")
                    ->orWhere('tags', 'like', "%{$term}%");
            })
            ->orderBy('orden')
            ->get();
    }

    public function paginate(array $filtros = []): LengthAwarePaginator
    {
        $query = BibliotecaMultimedia::query();

        if (!empty($filtros['tipo'])) {
            $query->porTipo($filtros['tipo']);
        }

        if (!empty($filtros['tag'])) {
            $query->conTag($filtros['tag']);
        }

        if (!empty($filtros['search'])) {
            $search = $filtros['search'];
            $query->where(function ($q) use ($search) {
                $q->where('nombre', 'like', "%{$search}%")
                    ->orWhere('descripcion', 'like', "%{$search}%")
                    ->orWhere('tags', 'like', "%{$search}%");
            });
        }

        if (isset($filtros['activo'])) {
            $query->where('activo', $filtros['activo']);
        }

        $sortBy = $filtros['sort_by'] ?? 'orden';
        $sortDir = $filtros['sort_dir'] ?? 'asc';
        $query->orderBy($sortBy, $sortDir);

        $perPage = $filtros['per_page'] ?? 20;
        return $query->paginate($perPage);
    }
}
