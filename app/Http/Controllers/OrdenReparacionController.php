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

        $ordenes = OrdenReparacion::query()
            ->with(['vehiculo.cliente', 'tecnico'])
            ->withSum('pagos', 'monto')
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
}