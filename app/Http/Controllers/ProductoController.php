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
}