<?php

namespace App\Http\Controllers;

use App\Models\Cliente;
use App\Models\OrdenReparacion;
use App\Models\Pago;
use App\Models\Producto;
use App\Models\User;
use App\Models\Vehiculo;
use App\Models\Venta;
use Illuminate\Support\Facades\Auth;

class InicioController extends Controller
{
    public function __invoke()
    {
        $usuario = Auth::user();

        // Portal exclusivo para usuarios con rol Cliente
        if ($usuario->tieneRol('cliente')) {
            $cliente = $usuario->cliente;

            $misVehiculos = $cliente
                ? $cliente->vehiculos()->withCount('ordenesReparacion')->orderBy('placa')->get()
                : collect();

            $misOrdenes = $cliente
                ? OrdenReparacion::with(['vehiculo', 'tecnico'])
                    ->withSum('pagos', 'monto')
                    ->whereHas('vehiculo', fn($q) => $q->where('cliente_id', $cliente->id))
                    ->latest()
                    ->get()
                : collect();

            $misVentas = $cliente
                ? Venta::withCount('detalles')
                    ->where('cliente_id', $cliente->id)
                    ->latest()
                    ->take(5)
                    ->get()
                : collect();

            return view('inicio', [
                'esCliente' => true,
                'cliente' => $cliente,
                'misVehiculos' => $misVehiculos,
                'misOrdenes' => $misOrdenes,
                'misVentas' => $misVentas,
                'estados' => OrdenReparacion::ESTADOS,
            ]);
        }

        // Panel del personal del taller (Administrador, Ventas, Técnico)
        $hoy = now()->toDateString();
        $inicioMes = now()->startOfMonth();

        $cobrosOrdenesHoy = (float) Pago::whereDate('fecha_pago', $hoy)->sum('monto');
        $ventasMostradorHoy = (float) Venta::whereDate('created_at', $hoy)->sum('total');
        $ingresosHoy = round($cobrosOrdenesHoy + $ventasMostradorHoy, 2);

        $cobrosOrdenesMes = (float) Pago::where('fecha_pago', '>=', $inicioMes)->sum('monto');
        $ventasMostradorMes = (float) Venta::where('created_at', '>=', $inicioMes)->sum('total');
        $ingresosMes = round($cobrosOrdenesMes + $ventasMostradorMes, 2);

        $conteoPorEstado = OrdenReparacion::query()
            ->selectRaw('estado, COUNT(*) as total')
            ->groupBy('estado')
            ->pluck('total', 'estado');

        $ordenesActivas = (int) ($conteoPorEstado['pendiente'] ?? 0)
            + (int) ($conteoPorEstado['en_proceso'] ?? 0)
            + (int) ($conteoPorEstado['esperando_repuestos'] ?? 0)
            + (int) ($conteoPorEstado['lista_para_entrega'] ?? 0);

        $resumenGeneral = [
            'clientes' => Cliente::count(),
            'vehiculos' => Vehiculo::count(),
            'tecnicos_activos' => User::query()->tecnicos()->activos()->count(),
            'productos' => Producto::count(),
        ];

        $productosStockBajo = Producto::query()
            ->conStockBajo()
            ->orderBy('stock')
            ->orderBy('nombre')
            ->take(8)
            ->get();

        $totalStockBajo = Producto::query()->conStockBajo()->count();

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
            'esCliente' => false,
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