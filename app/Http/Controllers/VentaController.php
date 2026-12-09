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
        $ventas = Venta::query()
            ->with(['cliente', 'user'])
            ->withCount('detalles')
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
}