<?php

namespace Database\Seeders;

use App\Models\MovimientoInventario;
use App\Models\Producto;
use App\Models\User;
use Illuminate\Database\Seeder;

class ProductoSeeder extends Seeder
{
    public function run(): void
    {
        $encargado = User::where('email', 'ventas@taller.test')->first();

        // 20 productos con stock disponible
        Producto::factory()->count(20)->create()->each(function (Producto $producto) use ($encargado) {
            MovimientoInventario::create([
                'producto_id' => $producto->id,
                'user_id' => $encargado->id,
                'tipo' => 'entrada',
                'cantidad' => $producto->stock,
                'motivo' => 'Inventario inicial del taller',
            ]);
        });

        // 2 productos sin stock (útil para probar RN06)
        Producto::factory()->sinStock()->count(2)->create();
    }
}