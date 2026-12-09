@extends('layouts.app')

@section('titulo', 'Clientes')

@section('contenido')
    <hgroup>
        <h1>Clientes</h1>
        <p>{{ $clientes->total() }} clientes encontrados</p>
    </hgroup>

    <form method="GET" action="{{ route('clientes.index') }}" role="search">
        <input type="search" name="buscar" value="{{ $buscar }}"
            placeholder="Buscar por DNI, apellidos o placa (ej. X1A-234)">
        <button type="submit">Buscar</button>
    </form>

    <p>
        @if (auth()->user()->tieneRol('administrador', 'encargado_ventas'))
            <a href="{{ route('clientes.create') }}" role="button">+ Registrar cliente</a>
        @endif
    </p>

    <table>
        <thead>
            <tr>
                <th>DNI</th>
                <th>Apellidos y nombres</th>
                <th>Teléfono</th>
                <th>Vehículos (Placas)</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            @forelse ($clientes as $cliente)
                <tr>
                    <td>{{ $cliente->dni }}</td>
                    <td>{{ $cliente->apellidos }}, {{ $cliente->nombres }}</td>
                    <td>{{ $cliente->telefono ?? '—' }}</td>
                    <td>
                        @forelse ($cliente->vehiculos as $vehiculo)
                            <small><strong>{{ $vehiculo->placa }}</strong> ({{ $vehiculo->marca }})</small>@if(!$loop->last), @endif
                        @empty
                            <span>Sin vehículos</span>
                        @endforelse
                    </td>
                    <td>
                        <a href="{{ route('clientes.show', $cliente) }}">Ver</a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5">No se encontraron clientes.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    {{ $clientes->links() }}
@endsection