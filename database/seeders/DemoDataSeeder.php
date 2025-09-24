<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Aula;
use App\Models\Objeto;
use App\Models\User;
use App\Models\Asignacion;
use Illuminate\Support\Facades\Hash;

class DemoDataSeeder extends Seeder
{
    public function run(): void
    {
        // Crear aulas
        $aulas = [
            ['nombre' => 'Aula 101', 'tipo' => 'salon', 'ubicacion' => 'Edificio A'],
            ['nombre' => 'Oficina Docente', 'tipo' => 'oficina', 'ubicacion' => 'Edificio B'],
            ['nombre' => 'Auditorio Central', 'tipo' => 'auditorio', 'ubicacion' => 'Edificio Principal'],
            ['nombre' => 'Aula 412', 'tipo' => 'salon', 'ubicacion' => 'Edificio C'],
        ];
        foreach ($aulas as $aula) {
            Aula::firstOrCreate($aula);
        }

        // Crear objetos
        $objetos = [
            ['nombre' => 'Proyector', 'estado' => 'bueno', 'cantidad' => 1, 'aula_id' => 1],
            ['nombre' => 'Sillas', 'estado' => 'bueno', 'cantidad' => 30, 'aula_id' => 1],
            ['nombre' => 'Computadora', 'estado' => 'regular', 'cantidad' => 2, 'aula_id' => 2],
            ['nombre' => 'Micrófono', 'estado' => 'bueno', 'cantidad' => 3, 'aula_id' => 3],
            ['nombre' => 'Pizarrón', 'estado' => 'malo', 'cantidad' => 1, 'aula_id' => 4],
        ];
        foreach ($objetos as $objeto) {
            Objeto::firstOrCreate($objeto);
        }

        // Crear usuarios
        $usuarios = [
            ['name' => 'Martha Moya', 'email' => 'martha@school.com', 'password' => Hash::make('password'), 'aula_id' => 4],
            ['name' => 'Carlos Rector', 'email' => 'rector@school.com', 'password' => Hash::make('password')],
            ['name' => 'Ana Coordinadora', 'email' => 'coordinador@school.com', 'password' => Hash::make('password')],
            ['name' => 'Pedro Profesor', 'email' => 'profesor@school.com', 'password' => Hash::make('password'), 'aula_id' => 1],
        ];
        foreach ($usuarios as $i => $usuario) {
            $user = User::firstOrCreate(['email' => $usuario['email']], $usuario);
            if ($i == 0 || $i == 3) $user->assignRole('profesor');
            if ($i == 1) $user->assignRole('rector');
            if ($i == 2) $user->assignRole('coordinador');
        }

        // Asignar aulas a profesores
        Asignacion::firstOrCreate(['user_id' => 1, 'aula_id' => 4]); // Martha Moya - Aula 412
        Asignacion::firstOrCreate(['user_id' => 4, 'aula_id' => 1]); // Pedro Profesor - Aula 101
    }
}
