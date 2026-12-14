@extends('layouts.app')

@section('titulo', 'Vehículo ' . $vehiculo->placa)

@section('contenido')
    <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:1rem;">
        <h1>{{ $vehiculo->placa }} · {{ $vehiculo->marca }} {{ $vehiculo->modelo }}</h1>
        <div class="acciones">
            @if (auth()->user()->tieneRol('administrador', 'tecnico_mecanico', 'encargado_ventas'))
                <a href="{{ route('vehiculos.edit', $vehiculo) }}" role="button">Editar</a>
            @endif

            @if (auth()->user()->tieneRol('administrador') && $vehiculo->ordenesReparacion->isEmpty() && !$vehiculo->citas()->exists() && !$vehiculo->consultas()->exists())
                <form method="POST" action="{{ route('vehiculos.destroy', $vehiculo) }}"
                    onsubmit="return confirm('¿Seguro que deseas eliminar el vehículo {{ $vehiculo->placa }}?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="contrast">Eliminar</button>
                </form>
            @endif

            <a href="{{ route('vehiculos.index') }}" role="button" class="secondary">Volver</a>
        </div>
    </div>

    <article>
        <div class="grid">
            <div>
                <p><strong>Propietario:</strong>
                    @if (auth()->user()->tieneRol('cliente'))
                        {{ $vehiculo->cliente->apellidos }}, {{ $vehiculo->cliente->nombres }}
                    @else
                        <a href="{{ route('clientes.show', $vehiculo->cliente) }}">
                            {{ $vehiculo->cliente->apellidos }}, {{ $vehiculo->cliente->nombres }}
                        </a>
                    @endif
                    (DNI: {{ $vehiculo->cliente->dni }})
                </p>
                <p><strong>Teléfono / Correo:</strong>
                    {{ $vehiculo->cliente->telefono ?? 'Sin teléfono' }} · {{ $vehiculo->cliente->user?->email ?? 'Sin correo' }}
                </p>
            </div>
            <div>
                <p><strong>Año:</strong> {{ $vehiculo->anio ?? 'No registrado' }}</p>
                <p><strong>Color:</strong> {{ $vehiculo->color ?? 'No registrado' }}</p>
                <p><strong>Registrado el:</strong> {{ $vehiculo->created_at->format('d/m/Y H:i') }}</p>
            </div>
        </div>
    </article>

    <h2>Historial de órdenes de reparación ({{ $vehiculo->ordenesReparacion->count() }})</h2>

    @if ($vehiculo->ordenesReparacion->isEmpty())
        <p>Este vehículo aún no tiene órdenes de reparación registradas.</p>
    @else
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Fecha</th>
                    <th>Falla reportada</th>
                    <th>Técnico</th>
                    <th>Estado</th>
                    <th>Total</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @foreach ($vehiculo->ordenesReparacion as $orden)
                    <tr>
                        <td><strong>#{{ $orden->id }}</strong></td>
                        <td>{{ $orden->created_at->format('d/m/Y') }}</td>
                        <td>{{ $orden->falla_reportada }}</td>
                        <td>{{ $orden->tecnico?->name ?? 'Sin asignar' }}</td>
                        <td>{{ $orden->etiquetaEstado() }}</td>
                        <td>S/ {{ number_format((float) $orden->costo_total, 2) }}</td>
                        <td><a href="{{ route('ordenes.show', $orden) }}">Ver detalle</a></td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
@endsection