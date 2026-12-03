<?php

namespace Database\Factories;

use App\Models\Consulta;
use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Vehiculo;

/**
 * @extends Factory<Consulta>
 */
class ConsultaFactory extends Factory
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
            'asunto' => fake()->randomElement([
                'Ruido metálico al frenar',
                'Consumo excesivo de combustible',
                'Vibración en el volante a alta velocidad',
                'Cotización de cambio de embrague',
            ]),
            'mensaje' => fake()->paragraph(),
            'respuesta' => null,
            'estado' => 'pendiente',
        ];
    }
}
