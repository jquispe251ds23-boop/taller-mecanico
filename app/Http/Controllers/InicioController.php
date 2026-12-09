<?php

namespace App\Http\Controllers;

use App\Models\Cliente;
use App\Models\OrdenReparacion;
use App\Models\Pago;
use App\Models\Producto;
use App\Models\User;
use App\Models\Vehiculo;
use App\Models\Venta;

class InicioController extends Controller
{
    public function __invoke()
    {
        $hoy = now()->toDateString();
        $inicioMes = now()->startOfMonth();

        // 1. Indicadores financieros (Reparaciones cobradas + Ventas de mostrador)
        $cobrosOrdenesHoy = (float) Pago::whereDate('fecha_pago', $hoy)->sum('monto');
        $ventasMostradorHoy = (float) Venta::whereDate('created_at', $hoy)->sum('total');
        $ingresosHoy = round($cobrosOrdenesHoy + $ventasMostradorHoy, 2);

        $cobrosOrdenesMes = (float) Pago::where('fecha_pago', '>=', $inicioMes)->sum('monto');
        $ventasMostradorMes = (float) Venta::where('created_at', '>=', $inicioMes)->sum('total');
        $ingresosMes = round($cobrosOrdenesMes + $ventasMostradorMes, 2);

        // 2. Estado operativo del taller
        $conteoPorEstado = OrdenReparacion::query()
            ->selectRaw('estado, COUNT(*) as total')
            ->groupBy('estado')
            ->pluck('total', 'estado');

        $ordenesActivas = (int) ($conteoPorEstado['pendiente'] ?? 0)
            + (int) ($conteoPorEstado['en_proceso'] ?? 0)
            + (int) ($conteoPorEstado['esperando_repuestos'] ?? 0)
            + (int) ($conteoPorEstado['lista_para_entrega'] ?? 0);

        // 3. Conteos generales
        $resumenGeneral = [
            'clientes' => Cliente::count(),
            'vehiculos' => Vehiculo::count(),
            'tecnicos_activos' => User::query()->tecnicos()->activos()->count(),
            'productos' => Producto::count(),
        ];

        // 4. Alertas de inventario (stock <= stock_minimo)
        $productosStockBajo = Producto::query()
            ->conStockBajo()
            ->orderBy('stock')
            ->orderBy('nombre')
            ->take(8)
            ->get();

        $totalStockBajo = Producto::query()->conStockBajo()->count();

        // 5. Actividad reciente
        $ordenesRecientes = OrdenReparacion::query()
            ->with(['vehiculo.cliente', 'tecnico'])
            ->latest()
            ->take(6)
            ->get();

        $ventasRecientes = Venta::query()
            ->with(['cliente'])
            ->withCount('detalles')
            ->latest()
            ->take(5)
            ->get();

        return view('inicio', [
            'ingresosHoy' => $ingresosHoy,
            'cobrosOrdenesHoy' => $cobrosOrdenesHoy,
            'ventasMostradorHoy' => $ventasMostradorHoy,
            'ingresosMes' => $ingresosMes,
            'cobrosOrdenesMes' => $cobrosOrdenesMes,
            'ventasMostradorMes' => $ventasMostradorMes,
            'estados' => OrdenReparacion::ESTADOS,
            'conteoPorEstado' => $conteoPorEstado,
            'ordenesActivas' => $ordenesActivas,
            'resumenGeneral' => $resumenGeneral,
            'productosStockBajo' => $productosStockBajo,
            'totalStockBajo' => $totalStockBajo,
            'ordenesRecientes' => $ordenesRecientes,
            'ventasRecientes' => $ventasRecientes,
        ]);
    }
}