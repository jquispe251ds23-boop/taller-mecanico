<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreDetalleVentaRequest;
use App\Http\Requests\StoreVentaRequest;
use App\Models\Cliente;
use App\Models\DetalleVenta;
use App\Models\MovimientoInventario;
use App\Models\Producto;
use App\Models\User;
use App\Models\Venta;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class VentaController extends Controller
{
    public function index(Request $request)
    {
        $usuario = Auth::user();

        $ventas = Venta::query()
            ->with(['cliente', 'user'])
            ->withCount('detalles')
            ->when($usuario->tieneRol('cliente'), function ($query) use ($usuario) {
                $query->where('cliente_id', $usuario->cliente?->id ?? 0);
            })
            ->buscar($request->query('q'))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('ventas.index', [
            'ventas' => $ventas,
            'q' => (string) $request->query('q', ''),
        ]);
    }

    public function create(Request $request)
    {
        $clientes = Cliente::query()
            ->orderBy('apellidos')
            ->orderBy('nombres')
            ->get();

        $productosDisponibles = Producto::query()
            ->where('stock', '>', 0)
            ->orderBy('nombre')
            ->get();

        return view('ventas.create', [
            'clientes' => $clientes,
            'productosDisponibles' => $productosDisponibles,
            'metodosPago' => Venta::METODOS,
            'clienteSeleccionado' => $request->query('cliente_id'),
        ]);
    }

    public function store(StoreVentaRequest $request)
    {
        $datos = $request->validated();
        $usuarioId = Auth::id() ?? User::query()->value('id');

        if (!$usuarioId) {
            return redirect()->route('ventas.create')
                ->withInput()
                ->with('error', 'No existe un usuario registrado en el sistema para auditar la venta.');
        }

        try {
            $venta = DB::transaction(function () use ($datos, $usuarioId) {
                $producto = Producto::whereKey($datos['producto_id'])
                    ->lockForUpdate()
                    ->firstOrFail();

                if ($producto->stock < $datos['cantidad']) {
                    throw new \DomainException(
                        "Stock insuficiente para {$producto->nombre}: solo hay {$producto->stock} unidad(es) disponibles."
                    );
                }

                $subtotal = round($datos['cantidad'] * (float) $producto->precio_venta, 2);

                $venta = Venta::create([
                    'cliente_id' => $datos['cliente_id'] ?? null,
                    'user_id' => $usuarioId,
                    'total' => $subtotal,
                    'metodo_pago' => $datos['metodo_pago'],
                ]);

                $venta->detalles()->create([
                    'producto_id' => $producto->id,
                    'cantidad' => $datos['cantidad'],
                    'precio_unitario' => $producto->precio_venta,
                ]);

                $producto->decrement('stock', $datos['cantidad']);

                MovimientoInventario::create([
                    'producto_id' => $producto->id,
                    'user_id' => $usuarioId,
                    'tipo' => 'salida',
                    'cantidad' => $datos['cantidad'],
                    'motivo' => "Venta de mostrador #{$venta->id}",
                ]);

                return $venta;
            });
        } catch (\DomainException $e) {
            return redirect()->route('ventas.create')
                ->withInput()
                ->with('error', $e->getMessage());
        }

        return redirect()->route('ventas.show', $venta)
            ->with('ok', "Venta #{$venta->id} iniciada. Puedes seguir agregando más productos si lo deseas.");
    }

    public function show(Venta $venta)
    {
        $usuario = Auth::user();

        if ($usuario->tieneRol('cliente')) {
            $clienteId = $usuario->cliente?->id;
            if (!$clienteId || $venta->cliente_id !== $clienteId) {
                abort(403, 'Solo puedes consultar tus propias compras.');
            }
        }

        $venta->load([
            'cliente',
            'user',
            'detalles.producto',
        ]);

        $productosDisponibles = $usuario->tieneRol('administrador', 'encargado_ventas')
            ? Producto::query()->where('stock', '>', 0)->orderBy('nombre')->get()
            : collect();

        return view('ventas.show', [
            'venta' => $venta,
            'productosDisponibles' => $productosDisponibles,
        ]);
    }

    public function agregarDetalle(StoreDetalleVentaRequest $request, Venta $venta)
    {
        $datos = $request->validated();
        $usuarioId = Auth::id() ?? User::query()->value('id');

        if (!$usuarioId) {
            return redirect()->route('ventas.show', $venta)
                ->with('error', 'No existe un usuario registrado en el sistema para auditar el movimiento.');
        }

        try {
            DB::transaction(function () use ($venta, $datos, $usuarioId) {
                $producto = Producto::whereKey($datos['producto_id'])
                    ->lockForUpdate()
                    ->firstOrFail();

                if ($producto->stock < $datos['cantidad']) {
                    throw new \DomainException(
                        "Stock insuficiente para {$producto->nombre}: solo hay {$producto->stock} unidad(es) disponibles."
                    );
                }

                $detalleExistente = $venta->detalles()
                    ->where('producto_id', $producto->id)
                    ->first();

                if ($detalleExistente) {
                    $detalleExistente->increment('cantidad', $datos['cantidad']);
                } else {
                    $venta->detalles()->create([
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
                    'motivo' => "Venta de mostrador #{$venta->id}",
                ]);

                $venta->recalcularTotal();
            });
        } catch (\DomainException $e) {
            return redirect()->route('ventas.show', $venta)
                ->withInput()
                ->with('error', $e->getMessage());
        }

        return redirect()->route('ventas.show', $venta)
            ->with('ok', 'Producto agregado a la venta y descontado del inventario.');
    }

    public function eliminarDetalle(Venta $venta, DetalleVenta $detalle)
    {
        if ($detalle->venta_id !== $venta->id) {
            abort(404);
        }

        if ($venta->detalles()->count() <= 1) {
            return redirect()->route('ventas.show', $venta)
                ->with('error', 'La venta debe conservar al menos un producto. Si deseas cancelarla por completo, usa "Anular venta".');
        }

        $usuarioId = Auth::id() ?? User::query()->value('id');

        DB::transaction(function () use ($venta, $detalle, $usuarioId) {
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
                    'motivo' => "Devolución desde venta #{$venta->id}",
                ]);
            }

            $venta->recalcularTotal();
        });

        return redirect()->route('ventas.show', $venta)
            ->with('ok', 'Producto retirado de la venta y devuelto al stock.');
    }

    public function destroy(Venta $venta)
    {
        $usuarioId = Auth::id() ?? User::query()->value('id');
        $numero = $venta->id;

        try {
            DB::transaction(function () use ($venta, $usuarioId, $numero) {
                $venta->load('detalles');

                foreach ($venta->detalles as $detalle) {
                    $producto = Producto::whereKey($detalle->producto_id)
                        ->lockForUpdate()
                        ->firstOrFail();

                    $producto->increment('stock', $detalle->cantidad);

                    if ($usuarioId) {
                        MovimientoInventario::create([
                            'producto_id' => $producto->id,
                            'user_id' => $usuarioId,
                            'tipo' => 'entrada',
                            'cantidad' => $detalle->cantidad,
                            'motivo' => "Anulación de venta #{$numero}",
                        ]);
                    }
                }

                $venta->delete();
            });

            return redirect()->route('ventas.index')
                ->with('ok', "Venta #{$numero} anulada correctamente y stock devuelto al inventario.");
        } catch (QueryException) {
            return redirect()->route('ventas.show', $venta)
                ->with('error', "No se pudo anular la venta #{$numero} porque está vinculada a otros registros.");
        }
    }
}