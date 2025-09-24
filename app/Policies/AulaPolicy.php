<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Aula;

class AulaPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('ver aulas');
    }

    public function view(User $user, Aula $aula): bool
    {
        if ($user->hasRole('profesor')) {
            return $user->aula_id === $aula->id;
        }
        return $user->can('ver aulas');
    }

    public function create(User $user): bool
    {
        return $user->can('gestionar usuarios');
    }

    public function update(User $user, Aula $aula): bool
    {
        return $user->can('gestionar usuarios');
    }

    public function delete(User $user, Aula $aula): bool
    {
        return $user->can('gestionar usuarios');
    }
}
