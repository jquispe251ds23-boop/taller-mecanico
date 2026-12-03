<?php

namespace Database\Factories;

use App\Models\Vehiculo;
use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Cliente;

/**
 * @extends Factory<Vehiculo>
 */
class VehiculoFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $marcasModelos = [
            'Toyota' => ['Hilux', 'Yaris', 'Corolla', 'RAV4'],
            'Hyundai' => ['Accent', 'Tucson', 'Elantra', 'Santa Fe'],
            'Kia' => ['Rio', 'Sportage', 'Picanto', 'Cerato'],
            'Nissan' => ['Sentra', 'Frontier', 'Versa', 'Qashqai'],
            'Suzuki' => ['Swift', 'Grand Vitara', 'Alto'],
            'Chevrolet' => ['Sail', 'Onix', 'Tracker'],
        ];

        $marca = fake()->randomElement(array_keys($marcasModelos));
        $modelo = fake()->randomElement($marcasModelos[$marca]);

        return [
            'cliente_id' => Cliente::factory(),
            'placa' => strtoupper(fake()->unique()->bothify('?##-###')),
            'marca' => $marca,
            'modelo' => $modelo,
            'anio' => fake()->numberBetween(2008, 2026),
            'color' => fake()->randomElement(['Blanco', 'Plata', 'Negro', 'Gris', 'Rojo', 'Azul']),
        ];
    }
}
