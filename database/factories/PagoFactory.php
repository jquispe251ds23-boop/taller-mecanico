<?php

namespace Database\Factories;

use App\Models\Pago;
use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\OrdenReparacion;

/**
 * @extends Factory<Pago>
 */
class PagoFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'orden_reparacion_id' => OrdenReparacion::factory(),
            'monto' => fake()->randomFloat(2, 50, 500),
            'metodo_pago' => fake()->randomElement(['efectivo', 'tarjeta', 'transferencia', 'yape_plin']),
            'fecha_pago' => now(),
        ];
    }
}
