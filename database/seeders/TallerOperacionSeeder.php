<?php

namespace Database\Seeders;

use App\Models\Cita;
use App\Models\Cliente;
use App\Models\Consulta;
use App\Models\DetalleReparacion;
use App\Models\DetalleVenta;
use App\Models\OrdenReparacion;
use App\Models\Pago;
use App\Models\Producto;
use App\Models\User;
use App\Models\Vehiculo;
use App\Models\Venta;
use Illuminate\Database\Seeder;

class TallerOperacionSeeder extends Seeder
{
    public function run(): void
    {
        $vehiculos = Vehiculo::all();
        $productos = Producto::where('stock', '>', 5)->get();
        $mecanico = User::where('email', 'mecanico@taller.test')->first();
        $vendedor = User::where('email', 'ventas@taller.test')->first();

        // 1. Crear 15 citas y 10 consultas de clientes
        Cita::factory()->count(15)->recycle($vehiculos)->create();
        Consulta::factory()->count(10)->recycle($vehiculos)->create();

        // 2. Crear 20 órdenes de reparación con repuestos y pagos coherentes (RN05, RN08)
        foreach ($vehiculos->random(20) as $vehiculo) {
            $estado = fake()->randomElement(['pendiente', 'en_reparacion', 'finalizada', 'entregada']);
            $manoObra = fake()->randomFloat(2, 60, 350);

            $orden = OrdenReparacion::factory()->create([
                'vehiculo_id' => $vehiculo->id,
                'tecnico_id' => $mecanico->id,
                'costo_mano_obra' => $manoObra,
                'costo_total' => $manoObra,
                'estado' => $estado,
            ]);

            $totalRepuestos = 0;

            foreach ($productos->random(fake()->numberBetween(1, 3)) as $prod) {
                $cantidad = fake()->numberBetween(1, 2);
                DetalleReparacion::create([
                    'orden_reparacion_id' => $orden->id,
                    'producto_id' => $prod->id,
                    'cantidad' => $cantidad,
                    'precio_unitario' => $prod->precio_venta,
                ]);
                $totalRepuestos += $cantidad * $prod->precio_venta;
            }

            $costoTotal = round($manoObra + $totalRepuestos, 2);
            $orden->update(['costo_total' => $costoTotal]);

            // Registrar pagos si está finalizada o entregada
            if (in_array($estado, ['finalizada', 'entregada'])) {
                Pago::create([
                    'orden_reparacion_id' => $orden->id,
                    'monto' => $costoTotal,
                    'metodo_pago' => fake()->randomElement(['efectivo', 'tarjeta', 'transferencia', 'yape_plin']),
                    'fecha_pago' => now(),
                ]);
            }
        }

        // 3. Crear 10 ventas directas de repuestos
        $clientes = Cliente::all();
        for ($i = 0; $i < 10; $i++) {
            $venta = Venta::create([
                'cliente_id' => $clientes->random()->id,
                'user_id' => $vendedor->id,
                'total' => 0,
            ]);

            $totalVenta = 0;
            foreach ($productos->random(2) as $prod) {
                $cantidad = fake()->numberBetween(1, 2);
                DetalleVenta::create([
                    'venta_id' => $venta->id,
                    'producto_id' => $prod->id,
                    'cantidad' => $cantidad,
                    'precio_unitario' => $prod->precio_venta,
                ]);
                $totalVenta += $cantidad * $prod->precio_venta;
            }
            $venta->update(['total' => round($totalVenta, 2)]);
        }
    }
}