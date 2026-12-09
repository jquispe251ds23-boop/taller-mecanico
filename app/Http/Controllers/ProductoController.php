<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreMovimientoInventarioRequest;
use App\Http\Requests\StoreProductoRequest;
use App\Http\Requests\UpdateProductoRequest;
use App\Models\MovimientoInventario;
use App\Models\Producto;
use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ProductoController extends Controller
{
    public function index(Request $request)
    {
        $soloStockBajo = $request->boolean('stock_bajo');

        $productos = Producto::query()
            ->buscar($request->query('q'))
            ->when($soloStockBajo, fn($query) => $query->conStockBajo())
            ->orderBy('nombre')
            ->paginate(15)
            ->withQueryString();

        $totalStockBajo = Producto::conStockBajo()->count();

        return view('productos.index', [
            'productos' => $productos,
            'q' => (string) $request->query('q', ''),
            'soloStockBajo' => $soloStockBajo,
            'totalStockBajo' => $totalStockBajo,
        ]);
    }

    public function create()
    {
        $producto = new Producto([
            'stock' => 0,
            'stock_minimo' => 5,
        ]);

        return view('productos.create', [
            'producto' => $producto,
        ]);
    }

    public function store(StoreProductoRequest $request)
    {
        $producto = Producto::create($request->validated());

        return redirect()->route('productos.index')
            ->with('ok', "Producto {$producto->codigo} ({$producto->nombre}) registrado correctamente.");
    }

    public function show(Producto $producto)
    {
        $producto->load([
            'movimientosInventario' => fn($query) => $query->with('user')->latest(),
        ]);

        return view('productos.show', [
            'producto' => $producto,
        ]);
    }

    public function registrarMovimiento(StoreMovimientoInventarioRequest $request, Producto $producto)
    {
        $datos = $request->validated();
        $usuarioId = Auth::id() ?? User::query()->value('id');

        if (!$usuarioId) {
            return redirect()->route('productos.show', $producto)
                ->with('error', 'No existe un usuario registrado en el sistema para auditar el movimiento.');
        }

        try {
            DB::transaction(function () use ($producto, $datos, $usuarioId) {
                $productoBloqueado = Producto::whereKey($producto->id)
                    ->lockForUpdate()
                    ->firstOrFail();

                if ($datos['tipo'] === 'salida' && $productoBloqueado->stock < $datos['cantidad']) {
                    throw new \DomainException(
                        "Stock insuficiente: solo hay {$productoBloqueado->stock} unidad(es) disponibles."
                    );
                }

                MovimientoInventario::create([
                    'producto_id' => $productoBloqueado->id,
                    'user_id' => $usuarioId,
                    'tipo' => $datos['tipo'],
                    'cantidad' => $datos['cantidad'],
                    'motivo' => trim($datos['motivo']),
                ]);

                if ($datos['tipo'] === 'entrada') {
                    $productoBloqueado->increment('stock', $datos['cantidad']);
                } else {
                    $productoBloqueado->decrement('stock', $datos['cantidad']);
                }
            });
        } catch (\DomainException $e) {
            return redirect()->route('productos.show', $producto)
                ->withInput()
                ->with('error', $e->getMessage());
        }

        $accion = $datos['tipo'] === 'entrada' ? 'Entrada' : 'Salida';

        return redirect()->route('productos.show', $producto)
            ->with('ok', "{$accion} de {$datos['cantidad']} unidad(es) registrada correctamente.");
    }

    public function edit(Producto $producto)
    {
        return view('productos.edit', [
            'producto' => $producto,
        ]);
    }

    public function update(UpdateProductoRequest $request, Producto $producto)
    {
        $producto->update($request->validated());

        return redirect()->route('productos.show', $producto)
            ->with('ok', "Producto {$producto->codigo} actualizado correctamente.");
    }

    public function destroy(Producto $producto)
    {
        if (
            $producto->movimientosInventario()->exists() ||
            $producto->detallesReparacion()->exists() ||
            $producto->detallesVenta()->exists()
        ) {
            return redirect()->route('productos.show', $producto)
                ->with('error', "No se puede eliminar el producto {$producto->codigo} porque tiene movimientos, reparaciones o ventas asociadas.");
        }

        try {
            $codigo = $producto->codigo;
            $producto->delete();

            return redirect()->route('productos.index')
                ->with('ok', "Producto {$codigo} eliminado correctamente.");
        } catch (QueryException) {
            return redirect()->route('productos.show', $producto)
                ->with('error', "No se puede eliminar el producto {$producto->codigo} porque está vinculado a otros registros.");
        }
    }
}