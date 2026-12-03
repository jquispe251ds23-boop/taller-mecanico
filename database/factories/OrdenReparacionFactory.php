<?php

namespace Database\Factories;

use App\Models\OrdenReparacion;
use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Vehiculo;
use App\Models\User;

/**
 * @extends Factory<OrdenReparacion>
 */
class OrdenReparacionFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $manoObra = fake()->randomFloat(2, 50, 450);

        return [
            'vehiculo_id' => Vehiculo::factory(),
            'tecnico_id' => User::factory()->state(['rol' => 'tecnico_mecanico']),
            'falla_reportada' => fake()->randomElement([
                'Pérdida de potencia al subir pendientes',
                'Fuga de aceite por el cárter',
                'Desgaste irregular en neumáticos delanteros',
                'Recalentamiento del motor en tráfico',
                'Falla en el encendido en frío',
            ]),
            'diagnostico' => fake()->sentence(),
            'trabajos_realizados' => fake()->sentence(),
            'costo_mano_obra' => $manoObra,
            'costo_total' => $manoObra,
            'estado' => 'pendiente',
        ];
    }
}
