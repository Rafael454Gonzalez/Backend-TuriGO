<?php

namespace App\Policies;

use App\Models\User;

class BibliotecaPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasPermission('biblioteca.*') || $user->hasPermission('biblioteca.leer');
    }

    public function view(User $user): bool
    {
        return $user->hasPermission('biblioteca.*') || $user->hasPermission('biblioteca.leer');
    }

    public function create(User $user): bool
    {
        return $user->hasPermission('biblioteca.*');
    }

    public function update(User $user): bool
    {
        return $user->hasPermission('biblioteca.*');
    }

    public function delete(User $user): bool
    {
        return $user->hasPermission('biblioteca.*');
    }
}
