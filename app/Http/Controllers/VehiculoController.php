<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreVehiculoRequest;
use App\Http\Requests\UpdateVehiculoRequest;
use App\Models\Cliente;
use App\Models\Vehiculo;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;

class VehiculoController extends Controller
{
    public function index(Request $request)
    {
        $vehiculos = Vehiculo::with('cliente')
            ->withCount('ordenesReparacion')
            ->buscar($request->query('q'))
            ->orderBy('placa')
            ->paginate(15)
            ->withQueryString();

        return view('vehiculos.index', [
            'vehiculos' => $vehiculos,
            'q' => (string) $request->query('q', ''),
        ]);
    }

    public function create(Request $request)
    {
        $clientes = Cliente::orderBy('apellidos')
            ->orderBy('nombres')
            ->get(['id', 'dni', 'nombres', 'apellidos']);

        return view('vehiculos.create', [
            'vehiculo' => new Vehiculo(),
            'clientes' => $clientes,
            'clienteSeleccionado' => $request->query('cliente_id'),
        ]);
    }

    public function store(StoreVehiculoRequest $request)
    {
        $vehiculo = Vehiculo::create($request->validated());

        return redirect()->route('vehiculos.index')
            ->with('ok', "Vehículo {$vehiculo->placa} registrado correctamente.");
    }

    public function show(Vehiculo $vehiculo)
    {
        $vehiculo->load([
            'cliente',
            'ordenesReparacion' => fn($query) => $query->with('tecnico')->latest(),
        ]);

        return view('vehiculos.show', [
            'vehiculo' => $vehiculo,
        ]);
    }

    public function edit(Vehiculo $vehiculo)
    {
        $clientes = Cliente::orderBy('apellidos')
            ->orderBy('nombres')
            ->get(['id', 'dni', 'nombres', 'apellidos']);

        return view('vehiculos.edit', [
            'vehiculo' => $vehiculo,
            'clientes' => $clientes,
        ]);
    }

    public function update(UpdateVehiculoRequest $request, Vehiculo $vehiculo)
    {
        $vehiculo->update($request->validated());

        return redirect()->route('vehiculos.show', $vehiculo)
            ->with('ok', "Vehículo {$vehiculo->placa} actualizado correctamente.");
    }

    public function destroy(Vehiculo $vehiculo)
    {
        if (
            $vehiculo->ordenesReparacion()->exists() ||
            $vehiculo->citas()->exists() ||
            $vehiculo->consultas()->exists()
        ) {
            return redirect()->route('vehiculos.show', $vehiculo)
                ->with('error', "No se puede eliminar el vehículo {$vehiculo->placa} porque tiene historial asociado en el taller.");
        }

        try {
            $placa = $vehiculo->placa;
            $vehiculo->delete();

            return redirect()->route('vehiculos.index')
                ->with('ok', "Vehículo {$placa} eliminado correctamente.");
        } catch (QueryException) {
            return redirect()->route('vehiculos.show', $vehiculo)
                ->with('error', "No se puede eliminar el vehículo {$vehiculo->placa} porque está vinculado a otros registros.");
        }
    }
}