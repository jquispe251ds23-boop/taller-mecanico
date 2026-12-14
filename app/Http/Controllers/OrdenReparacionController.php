<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreDetalleReparacionRequest;
use App\Http\Requests\StoreOrdenReparacionRequest;
use App\Http\Requests\StorePagoRequest;
use App\Http\Requests\UpdateOrdenReparacionRequest;
use App\Models\DetalleReparacion;
use App\Models\MovimientoInventario;
use App\Models\OrdenReparacion;
use App\Models\Pago;
use App\Models\Producto;
use App\Models\User;
use App\Models\Vehiculo;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class OrdenReparacionController extends Controller
{
    public function index(Request $request)
    {
        $estadoSeleccionado = (string) $request->query('estado', '');
        $usuario = Auth::user();

        $ordenes = OrdenReparacion::query()
            ->with(['vehiculo.cliente', 'tecnico'])
            ->withSum('pagos', 'monto')
            ->when($usuario->tieneRol('cliente'), function ($query) use ($usuario) {
                $clienteId = $usuario->cliente?->id ?? 0;
                $query->whereHas('vehiculo', fn($q) => $q->where('cliente_id', $clienteId));
            })
            ->buscar($request->query('q'))
            ->porEstado($estadoSeleccionado)
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('ordenes.index', [
            'ordenes' => $ordenes,
            'estados' => OrdenReparacion::ESTADOS,
            'q' => (string) $request->query('q', ''),
            'estadoSeleccionado' => $estadoSeleccionado,
        ]);
    }

    public function create(Request $request)
    {
        $vehiculos = Vehiculo::with('cliente')
            ->orderBy('placa')
            ->get();

        $tecnicos = User::query()
            ->tecnicos()
            ->activos()
            ->orderBy('name')
            ->get();

        return view('ordenes.create', [
            'vehiculos' => $vehiculos,
            'tecnicos' => $tecnicos,
            'vehiculoSeleccionado' => $request->query('vehiculo_id'),
        ]);
    }

    public function store(StoreOrdenReparacionRequest $request)
    {
        $datos = $request->validated();
        $manoObra = round((float) ($datos['costo_mano_obra'] ?? 0), 2);

        $orden = OrdenReparacion::create([
            'vehiculo_id' => $datos['vehiculo_id'],
            'tecnico_id' => $datos['tecnico_id'] ?? null,
            'falla_reportada' => trim($datos['falla_reportada']),
            'diagnostico' => isset($datos['diagnostico']) ? trim($datos['diagnostico']) : null,
            'costo_mano_obra' => $manoObra,
            'costo_total' => $manoObra,
            'estado' => 'pendiente',
        ]);

        return redirect()->route('ordenes.show', $orden)
            ->with('ok', "Orden de reparación #{$orden->id} abierta correctamente.");
    }

    public function show(OrdenReparacion $orden)
    {
        $orden->load([
            'vehiculo.cliente',
            'tecnico',
            'detalles.producto',
            'pagos' => fn($query) => $query->latest('fecha_pago'),
        ]);

        if (Auth::user()->tieneRol('cliente') && $orden->vehiculo?->cliente_id !== Auth::user()->cliente?->id) {
            abort(403, 'Solo puedes consultar tus propias órdenes de reparación.');
        }
        
        $orden->load([
            'vehiculo.cliente',
            'tecnico',
            'detalles.producto',
            'pagos' => fn($query) => $query->latest('fecha_pago'),
        ]);

        $tecnicos = User::query()
            ->tecnicos()
            ->where(function ($q) use ($orden) {
                $q->activos()
                    ->when($orden->tecnico_id, fn($sub) => $sub->orWhere('id', $orden->tecnico_id));
            })
            ->orderBy('name')
            ->get();

        $productosDisponibles = Producto::query()
            ->where('stock', '>', 0)
            ->orderBy('nombre')
            ->get();

        $subtotalRepuestos = $orden->detalles->sum(fn($d) => $d->subtotal());
        $totalPagado = $orden->totalPagado();
        $saldoPendiente = $orden->saldoPendiente();

        return view('ordenes.show', [
            'orden' => $orden,
            'estados' => OrdenReparacion::ESTADOS,
            'metodosPago' => Pago::METODOS,
            'tecnicos' => $tecnicos,
            'productosDisponibles' => $productosDisponibles,
            'subtotalRepuestos' => $subtotalRepuestos,
            'totalPagado' => $totalPagado,
            'saldoPendiente' => $saldoPendiente,
        ]);
    }

    public function update(UpdateOrdenReparacionRequest $request, OrdenReparacion $orden)
    {
        $datos = $request->validated();

        if ($datos['estado'] === 'entregada' && $orden->saldoPendiente() > 0) {
            return redirect()->route('ordenes.show', $orden)
                ->withInput()
                ->with('error', 'No se puede marcar como entregada mientras exista un saldo pendiente de pago.');
        }

        DB::transaction(function () use ($orden, $datos) {
            $orden->update([
                'tecnico_id' => $datos['tecnico_id'] ?? null,
                'estado' => $datos['estado'],
                'falla_reportada' => trim($datos['falla_reportada']),
                'diagnostico' => isset($datos['diagnostico']) ? trim($datos['diagnostico']) : null,
                'trabajos_realizados' => isset($datos['trabajos_realizados']) ? trim($datos['trabajos_realizados']) : null,
                'costo_mano_obra' => round((float) $datos['costo_mano_obra'], 2),
            ]);

            $orden->recalcularTotal();
        });

        return redirect()->route('ordenes.show', $orden)
            ->with('ok', "Orden #{$orden->id} actualizada correctamente.");
    }

    public function agregarDetalle(StoreDetalleReparacionRequest $request, OrdenReparacion $orden)
    {
        if ($orden->estado === 'entregada') {
            return redirect()->route('ordenes.show', $orden)
                ->with('error', 'No se pueden agregar repuestos a una orden ya entregada.');
        }

        $datos = $request->validated();
        $usuarioId = Auth::id() ?? User::query()->value('id');

        if (!$usuarioId) {
            return redirect()->route('ordenes.show', $orden)
                ->with('error', 'No existe un usuario registrado en el sistema para auditar el movimiento.');
        }

        try {
            DB::transaction(function () use ($orden, $datos, $usuarioId) {
                $producto = Producto::whereKey($datos['producto_id'])
                    ->lockForUpdate()
                    ->firstOrFail();

                if ($producto->stock < $datos['cantidad']) {
                    throw new \DomainException(
                        "Stock insuficiente para {$producto->nombre}: solo hay {$producto->stock} unidad(es) disponibles."
                    );
                }

                $detalleExistente = $orden->detalles()
                    ->where('producto_id', $producto->id)
                    ->first();

                if ($detalleExistente) {
                    $detalleExistente->increment('cantidad', $datos['cantidad']);
                } else {
                    $orden->detalles()->create([
                        'producto_id' => $producto->id,
                        'cantidad' => $datos['cantidad'],
                        'precio_unitario' => $producto->precio_venta,
                    ]);
                }

                $producto->decrement('stock', $datos['cantidad']);

                MovimientoInventario::create([
                    'producto_id' => $producto->id,
                    'user_id' => $usuarioId,
                    'tipo' => 'salida',
                    'cantidad' => $datos['cantidad'],
                    'motivo' => "Orden de reparación #{$orden->id}",
                ]);

                $orden->recalcularTotal();
            });
        } catch (\DomainException $e) {
            return redirect()->route('ordenes.show', $orden)
                ->withInput()
                ->with('error', $e->getMessage());
        }

        return redirect()->route('ordenes.show', $orden)
            ->with('ok', 'Repuesto agregado a la orden y descontado del inventario.');
    }

    public function eliminarDetalle(OrdenReparacion $orden, DetalleReparacion $detalle)
    {
        if ($detalle->orden_reparacion_id !== $orden->id) {
            abort(404);
        }

        if ($orden->estado === 'entregada') {
            return redirect()->route('ordenes.show', $orden)
                ->with('error', 'No se pueden quitar repuestos de una orden ya entregada.');
        }

        $usuarioId = Auth::id() ?? User::query()->value('id');

        DB::transaction(function () use ($orden, $detalle, $usuarioId) {
            $producto = Producto::whereKey($detalle->producto_id)
                ->lockForUpdate()
                ->firstOrFail();

            $cantidadDevuelta = $detalle->cantidad;
            $detalle->delete();

            $producto->increment('stock', $cantidadDevuelta);

            if ($usuarioId) {
                MovimientoInventario::create([
                    'producto_id' => $producto->id,
                    'user_id' => $usuarioId,
                    'tipo' => 'entrada',
                    'cantidad' => $cantidadDevuelta,
                    'motivo' => "Devolución desde orden #{$orden->id}",
                ]);
            }

            $orden->recalcularTotal();
        });

        return redirect()->route('ordenes.show', $orden)
            ->with('ok', 'Repuesto retirado de la orden y devuelto al stock.');
    }

    public function registrarPago(StorePagoRequest $request, OrdenReparacion $orden)
    {
        $datos = $request->validated();
        $monto = round((float) $datos['monto'], 2);
        $saldoPendiente = $orden->saldoPendiente();

        if ($saldoPendiente <= 0) {
            return redirect()->route('ordenes.show', $orden)
                ->with('error', 'Esta orden ya se encuentra pagada en su totalidad.');
        }

        if ($monto > $saldoPendiente) {
            return redirect()->route('ordenes.show', $orden)
                ->withInput()
                ->with('error', 'El monto ingresado (S/ ' . number_format($monto, 2) . ') supera el saldo pendiente (S/ ' . number_format($saldoPendiente, 2) . ').');
        }

        $orden->pagos()->create([
            'monto' => $monto,
            'metodo_pago' => $datos['metodo_pago'],
            'fecha_pago' => now(),
        ]);

        return redirect()->route('ordenes.show', $orden)
            ->with('ok', 'Pago de S/ ' . number_format($monto, 2) . ' registrado correctamente.');
    }

    public function destroy(OrdenReparacion $orden)
    {
        if (
            $orden->estado !== 'pendiente' ||
            $orden->detalles()->exists() ||
            $orden->pagos()->exists()
        ) {
            return redirect()->route('ordenes.show', $orden)
                ->with('error', "No se puede eliminar la orden #{$orden->id} porque ya está en proceso, entregada o tiene repuestos/pagos registrados.");
        }

        try {
            $numero = $orden->id;
            $orden->delete();

            return redirect()->route('ordenes.index')
                ->with('ok', "Orden #{$numero} eliminada correctamente.");
        } catch (QueryException) {
            return redirect()->route('ordenes.show', $orden)
                ->with('error', "No se puede eliminar la orden #{$orden->id} porque está vinculada a otros registros.");
        }
    }
}