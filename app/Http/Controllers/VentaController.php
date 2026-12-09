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
}