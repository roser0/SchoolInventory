<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RolesAndPermissionsSeeder extends Seeder
{
    public function run(): void
    {
        // Crear permisos
        $permisos = [
            'asignar aulas',
            'ver objetos',
            'gestionar objetos',
            'ver aulas',
            'gestionar usuarios',
        ];
        foreach ($permisos as $permiso) {
            Permission::firstOrCreate(['name' => $permiso]);
        }

        // Obtener permisos
        $allPermissions = Permission::all();

        // Asignar permisos a roles
        $rector = Role::findByName('rector');
        $coordinador = Role::findByName('coordinador');
        $profesor = Role::findByName('profesor');
        $admin = Role::findByName('admin');

        $rector->syncPermissions(['asignar aulas', 'ver objetos', 'gestionar objetos', 'ver aulas', 'gestionar usuarios']);
        $coordinador->syncPermissions(['asignar aulas', 'ver objetos', 'gestionar objetos', 'ver aulas', 'gestionar usuarios']);
        $profesor->syncPermissions(['ver objetos', 'ver aulas']);
        $admin->syncPermissions($allPermissions);

        // Asignar rol admin al usuario principal
        $user = User::where('email', 'jero@jero.com')->first();
        if ($user) {
            $user->assignRole('admin');
        }
    }
}
