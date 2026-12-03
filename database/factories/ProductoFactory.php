<?php

namespace Database\Factories;

use App\Models\Producto;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Producto>
 */
class ProductoFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $repuestos = [
            'Filtro de aceite',
            'Filtro de aire',
            'Pastillas de freno delanteras',
            'Pastillas de freno traseras',
            'Bujía de encendido',
            'Aceite sintético 5W-30 (Galón)',
            'Aceite semisintético 10W-40 (Galón)',
            'Batería 12V 65Ah',
            'Amortiguador delantero',
            'Correa de distribución',
            'Faja de alternador',
            'Disco de freno ventilado',
            'Líquido de frenos DOT 4',
            'Refrigerante concentrado (Galón)',
            'Embrague completo',
        ];

        $compra = fake()->randomFloat(2, 15, 280);

        return [
            'codigo' => strtoupper(fake()->unique()->bothify('REP-####')),
            'nombre' => fake()->randomElement($repuestos) . ' ' . fake()->bothify('##'),
            'descripcion' => fake()->optional()->sentence(),
            'precio_compra' => $compra,
            'precio_venta' => round($compra * 1.35, 2),
            'stock' => fake()->numberBetween(10, 50),
            'stock_minimo' => 5,
        ];
    }

    public function sinStock(): static
    {
        return $this->state(fn() => ['stock' => 0]);
    }
}
