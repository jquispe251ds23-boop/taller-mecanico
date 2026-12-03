<?php

namespace Database\Factories;

use App\Models\Cita;
use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Vehiculo;

/**
 * @extends Factory<Cita>
 */
class CitaFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'vehiculo_id' => Vehiculo::factory(),
            'fecha_hora' => fake()->dateTimeBetween('+1 day', '+15 days'),
            'motivo' => fake()->randomElement([
                'Mantenimiento preventivo 10,000 km',
                'Revisión de frenos y suspensión',
                'Cambio de aceite y filtros',
                'Diagnóstico con escáner por luz Check Engine',
                'Alineamiento y balanceo',
            ]),
            'estado' => 'pendiente',
        ];
    }
}
