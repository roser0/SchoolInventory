<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Objeto;

class ObjetoPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('ver objetos');
    }

    public function view(User $user, Objeto $objeto): bool
    {
        if ($user->hasRole('profesor')) {
            return $user->aula_id === $objeto->aula_id;
        }
        return $user->can('ver objetos');
    }

    public function create(User $user): bool
    {
        return $user->can('gestionar objetos');
    }

    public function update(User $user, Objeto $objeto): bool
    {
        return $user->can('gestionar objetos');
    }

    public function delete(User $user, Objeto $objeto): bool
    {
        return $user->can('gestionar objetos');
    }
}
