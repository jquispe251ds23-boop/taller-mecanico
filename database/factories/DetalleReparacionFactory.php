<?php

namespace Database\Factories;

use App\Models\DetalleReparacion;
use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\OrdenReparacion;
use App\Models\Producto;

/**
 * @extends Factory<DetalleReparacion>
 */
class DetalleReparacionFactory extends Factory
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
            'producto_id' => Producto::factory(),
            'cantidad' => fake()->numberBetween(1, 4),
            'precio_unitario' => fake()->randomFloat(2, 20, 350),
        ];
    }
}
