<?php

namespace App\Http\Controllers;

use App\Models\Cliente;
use App\Http\Requests\StoreClienteRequest;
use App\Http\Requests\UpdateClienteRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Arr;

class ClienteController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $buscar = trim($request->input('buscar', ''));

        $clientes = Cliente::query()
            ->with('vehiculos')
            ->when($buscar, function ($consulta, $buscar) {
                $consulta->where('dni', 'like', "$buscar%")
                    ->orWhere('apellidos', 'ilike', "%$buscar%")
                    ->orWhereHas('vehiculos', function ($q) use ($buscar) {
                        $q->where('placa', 'ilike', "%$buscar%");
                    });
            })
            ->orderBy('apellidos')
            ->orderBy('nombres')
            ->paginate(10)
            ->withQueryString();

        return view('clientes.index', compact('clientes', 'buscar'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('clientes.create', ['cliente' => new Cliente()]);
    }

    public function store(StoreClienteRequest $request)
    {
        $datos = $request->validated();

        $cliente = DB::transaction(function () use ($datos) {
            $cliente = Cliente::create(Arr::only($datos, [
                'dni',
                'nombres',
                'apellidos',
                'telefono',
                'direccion',
            ]));

            if (!empty($datos['placa'])) {
                $cliente->vehiculos()->create([
                    'placa' => strtoupper(trim($datos['placa'])),
                    'marca' => $datos['marca'],
                    'modelo' => $datos['modelo'],
                    'anio' => $datos['anio'] ?? null,
                    'color' => $datos['color'] ?? null,
                ]);
            }

            return $cliente;
        });

        // Dentro de store(), reemplaza las últimas dos líneas por:
        return redirect()->route('clientes.show', $cliente)
            ->with('ok', 'Cliente registrado correctamente.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Cliente $cliente)
    {
        $vehiculos = $cliente->vehiculos()
            ->withCount(['ordenesReparacion', 'citas'])
            ->get();

        $reparaciones = $cliente->ordenesReparacion()
            ->with(['vehiculo', 'tecnico'])
            ->withSum('pagos', 'monto')
            ->latest()
            ->take(5)
            ->get();

        return view('clientes.show', compact('cliente', 'vehiculos', 'reparaciones'));
    }

    public function edit(Cliente $cliente)
    {
        return view('clientes.edit', compact('cliente'));
    }

    public function update(UpdateClienteRequest $request, Cliente $cliente)
    {
        $cliente->update($request->validated());

        return redirect()->route('clientes.show', $cliente)
            ->with('ok', 'Datos del cliente actualizados.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Cliente $cliente)
    {
        if ($cliente->vehiculos()->exists()) {
            return back()->with(
                'error',
                'No se puede eliminar: el cliente tiene vehículos registrados en el taller.'
            );
        }

        if ($cliente->ventas()->exists()) {
            return back()->with(
                'error',
                'No se puede eliminar: el cliente tiene ventas registradas en su historial.'
            );
        }

        $cliente->delete();

        return redirect()->route('clientes.index')
            ->with('ok', 'Cliente eliminado correctamente.');
    }
}
