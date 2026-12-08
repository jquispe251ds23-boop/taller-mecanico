<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Http\Requests\StoreUserRequest;
use App\Http\Requests\UpdateUserRequest;
use Illuminate\Http\Request;

class TecnicoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $buscar = trim($request->input('buscar', ''));
        $especialidad = $request->input('especialidad');
        $estado = $request->input('estado', 'activos');

        $tecnicos = User::query()
            ->tecnicos()
            ->deEspecialidad($especialidad)
            ->when($estado === 'activos', fn($q) => $q->activos())
            ->when($estado === 'inactivos', fn($q) => $q->where('activo', false))
            ->when($buscar, function ($q, $buscar) {
                $q->where(function ($q) use ($buscar) {
                    $q->where('name', 'ilike', "%$buscar%")
                        ->orWhere('email', 'ilike', "%$buscar%")
                        ->orWhere('telefono', 'like', "$buscar%");
                });
            })
            ->withCount('ordenesAsignadas')
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('tecnicos.index', compact('tecnicos', 'buscar', 'especialidad', 'estado'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('tecnicos.create', [
            'tecnico' => new User(),
        ]);
    }

    public function store(StoreUserRequest $request)
    {
        $datos = $request->validated();
        $datos['rol'] = 'tecnico_mecanico';
        $datos['activo'] = true;

        User::create($datos);

        return redirect()->route('tecnicos.index')
            ->with('ok', 'Técnico mecánico registrado correctamente.');
    }

    /**
     * Display the specified resource.
     */
    public function show(User $tecnico)
    {
        $ordenes = $tecnico->ordenesAsignadas()
            ->with(['vehiculo.cliente'])
            ->latest()
            ->take(10)
            ->get();

        return view('tecnicos.show', [
            'tecnico' => $tecnico,
            'ordenes' => $ordenes,
        ]);
    }

    public function edit(User $tecnico)
    {
        return view('tecnicos.edit', [
            'tecnico' => $tecnico,
        ]);
    }

    public function update(UpdateUserRequest $request, User $tecnico)
    {
        $datos = $request->validated();

        if (empty($datos['password'])) {
            unset($datos['password']);
        }

        $tecnico->update($datos);

        return redirect()->route('tecnicos.show', $tecnico)
            ->with('ok', 'Datos del técnico mecánico actualizados.');
    }

    public function cambiarEstado(User $tecnico)
    {
        $tecnico->update([
            'activo' => !$tecnico->activo,
        ]);

        $mensaje = $tecnico->activo
            ? 'Técnico mecánico reactivado correctamente.'
            : 'Técnico mecánico desactivado.';

        return redirect()->route('tecnicos.show', $tecnico)
            ->with('ok', $mensaje);
    }

}
