<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Asignacion;

class AsignacionPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('asignar aulas');
    }

    public function view(User $user, Asignacion $asignacion): bool
    {
        if ($user->hasRole('profesor')) {
            return $user->id === $asignacion->user_id;
        }
        return $user->can('asignar aulas');
    }

    public function create(User $user): bool
    {
        return $user->can('asignar aulas');
    }

    public function update(User $user, Asignacion $asignacion): bool
    {
        return $user->can('asignar aulas');
    }

    public function delete(User $user, Asignacion $asignacion): bool
    {
        return $user->can('asignar aulas');
    }
}
