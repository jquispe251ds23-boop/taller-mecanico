@extends('layouts.app')

@section('titulo', 'Vehículos registrados')

@section('contenido')
    <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:1rem;">
        <h1>Vehículos</h1>
        <a href="{{ route('vehiculos.create') }}" role="button">+ Registrar vehículo</a>
    </div>

    <form method="GET" action="{{ route('vehiculos.index') }}">
        <fieldset role="group">
            <input type="search" name="q" value="{{ $q }}"
                   placeholder="Buscar por placa, marca, modelo, DNI o nombre del propietario…">
            <button type="submit">Buscar</button>
            @if ($q !== '')
                <a href="{{ route('vehiculos.index') }}" role="button" class="secondary">Limpiar</a>
            @endif
        </fieldset>
    </form>

    @if ($vehiculos->isEmpty())
        <p>No se encontraron vehículos registrados.</p>
    @else
        <table>
            <thead>
                <tr>
                    <th>Placa</th>
                    <th>Vehículo</th>
                    <th>Año / Color</th>
                    <th>Propietario</th>
                    <th>Órdenes</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @foreach ($vehiculos as $vehiculo)
                    <tr>
                        <td><strong>{{ $vehiculo->placa }}</strong></td>
                        <td>{{ $vehiculo->marca }} {{ $vehiculo->modelo }}</td>
                        <td>{{ $vehiculo->anio ?? '—' }} · {{ $vehiculo->color ?? 'Sin color' }}</td>
                        <td>
                            <a href="{{ route('clientes.show', $vehiculo->cliente) }}">
                                {{ $vehiculo->cliente->apellidos }}, {{ $vehiculo->cliente->nombres }}
                            </a>
                            <br><small>DNI: {{ $vehiculo->cliente->dni }}</small>
                        </td>
                        <td>{{ $vehiculo->ordenes_reparacion_count }}</td>
                        <td class="acciones">
                            <a href="{{ route('vehiculos.show', $vehiculo) }}">Ver</a>
                            <a href="{{ route('vehiculos.edit', $vehiculo) }}">Editar</a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        {{ $vehiculos->links() }}
    @endif
@endsection