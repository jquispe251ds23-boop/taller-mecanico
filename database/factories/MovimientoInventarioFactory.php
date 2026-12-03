<?php

namespace Database\Factories;

use App\Models\MovimientoInventario;
use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Producto;
use App\Models\User;

/**
 * @extends Factory<MovimientoInventario>
 */
class MovimientoInventarioFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'producto_id' => Producto::factory(),
            'user_id' => User::factory()->state(['rol' => 'encargado_ventas']),
            'tipo' => fake()->randomElement(['entrada', 'salida']),
            'cantidad' => fake()->numberBetween(1, 20),
            'motivo' => fake()->randomElement([
                'Compra a proveedor mayorista',
                'Reposición de stock mensual',
                'Ajuste de inventario físico',
            ]),
        ];
    }
}
