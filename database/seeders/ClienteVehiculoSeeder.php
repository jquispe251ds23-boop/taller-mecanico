<?php

namespace Database\Seeders;

use App\Models\Cliente;
use App\Models\User;
use App\Models\Vehiculo;
use Illuminate\Database\Seeder;

class ClienteVehiculoSeeder extends Seeder
{
    public function run(): void
    {
        // Cliente vinculado al usuario cliente@taller.test (para probar acceso de cliente)
        $usuarioCliente = User::where('email', 'cliente@taller.test')->first();

        $clientePrincipal = Cliente::factory()->create([
            'user_id' => $usuarioCliente->id,
            'nombres' => 'Juan Carlos',
            'apellidos' => 'Quispe Cusihuamán',
        ]);

        Vehiculo::factory()->count(2)->create([
            'cliente_id' => $clientePrincipal->id,
        ]);

        // 25 clientes adicionales, cada uno con 1 a 3 vehículos
        Cliente::factory()->count(25)->create()->each(function (Cliente $cliente) {
            Vehiculo::factory()
                ->count(fake()->numberBetween(1, 3))
                ->create(['cliente_id' => $cliente->id]);
        });
    }
}