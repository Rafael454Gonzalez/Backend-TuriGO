<?php

namespace App\Policies;

use App\Models\User;

class ConfiguracionPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user): bool
    {
        return true;
    }

    public function update(User $user): bool
    {
        return $user->hasPermission('*');
    }

    public function create(User $user): bool
    {
        return $user->hasPermission('*');
    }

    public function delete(User $user): bool
    {
        return $user->hasPermission('*');
    }
}
