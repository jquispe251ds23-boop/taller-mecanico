<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // La contraseña de todos los usuarios de prueba es: password
        User::factory()->create([
            'name'  => 'Dueño Administrador',
            'email' => 'admin@taller.test',
            'rol'   => 'administrador',
        ]);

        User::factory()->create([
            'name'  => 'Maestro Mecánico',
            'email' => 'mecanico@taller.test',
            'rol'   => 'tecnico_mecanico',
        ]);

        User::factory()->create([
            'name'  => 'Encargado Ventas',
            'email' => 'ventas@taller.test',
            'rol'   => 'encargado_ventas',
        ]);

        User::factory()->create([
            'name'  => 'Cliente Prueba',
            'email' => 'cliente@taller.test',
            'rol'   => 'cliente',
        ]);
    }
}