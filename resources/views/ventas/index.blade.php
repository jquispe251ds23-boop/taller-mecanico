@extends('layouts.app')

@section('titulo', auth()->user()->tieneRol('cliente') ? 'Mis compras' : 'Ventas de mostrador')

@section('contenido')
    @php
        $esCliente = auth()->user()->tieneRol('cliente');
    @endphp

    <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:1rem;">
        <h1>{{ $esCliente ? 'Mis compras en mostrador' : 'Ventas de mostrador' }}</h1>
        @if (auth()->user()->tieneRol('administrador', 'encargado_ventas'))
            <a href="{{ route('ventas.create') }}" role="button">+ Nueva venta</a>
        @endif
    </div>

    <form method="GET" action="{{ route('ventas.index') }}">
        <div class="grid">
            <input type="search" name="q" value="{{ $q }}"
                   placeholder="{{ $esCliente ? 'Buscar por # de compra…' : 'Buscar por # venta, cliente o DNI…' }}">

            <div class="acciones">
                <button type="submit">Buscar</button>
                @if ($q !== '')
                    <a href="{{ route('ventas.index') }}" role="button" class="secondary">Limpiar</a>
                @endif
            </div>
        </div>
    </form>

    @if ($ventas->isEmpty())
        <p>No se encontraron ventas registradas.</p>
    @else
        <figure>
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Fecha y hora</th>
                        <th>Cliente</th>
                        <th>Atendido por</th>
                        <th>Ítems</th>
                        <th>Pago</th>
                        <th>Total</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($ventas as $venta)
                        <tr>
                            <td><strong>#{{ $venta->id }}</strong></td>
                            <td>{{ $venta->created_at->format('d/m/Y H:i') }}</td>
                            <td>
                                @if ($venta->cliente)
                                    @if ($esCliente)
                                        {{ $venta->cliente->apellidos }}, {{ $venta->cliente->nombres }}
                                    @else
                                        <a href="{{ route('clientes.show', $venta->cliente) }}">
                                            {{ $venta->cliente->apellidos }}, {{ $venta->cliente->nombres }}
                                        </a>
                                    @endif
                                    <br><small>DNI: {{ $venta->cliente->dni }}</small>
                                @else
                                    <em>Cliente general (Mostrador)</em>
                                @endif
                            </td>
                            <td>{{ $venta->user?->name ?? 'Sistema' }}</td>
                            <td>{{ $venta->detalles_count }}</td>
                            <td>{{ $venta->etiquetaMetodo() }}</td>
                            <td><strong>S/ {{ number_format((float) $venta->total, 2) }}</strong></td>
                            <td class="acciones">
                                <a href="{{ route('ventas.show', $venta) }}">Ver detalle</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </figure>

        {{ $ventas->links() }}
    @endif
@endsection