@extends('layouts.app')

@section('titulo', 'Ficha del cliente')

@section('contenido')
    <hgroup>
        <h1>{{ $cliente->apellidos }}, {{ $cliente->nombres }}</h1>
        <p>DNI: {{ $cliente->dni }} · Cliente #{{ $cliente->id }}</p>
    </hgroup>

    <article>
        <p><strong>Celular:</strong> {{ $cliente->telefono ?? '—' }}</p>
        <p><strong>Dirección:</strong> {{ $cliente->direccion ?? '—' }}</p>
    </article>

    <h2>Vehículos registrados ({{ $vehiculos->count() }})</h2>
    @if ($vehiculos->isEmpty())
        <p>Este cliente no tiene vehículos registrados.</p>
    @else
        <table>
            <thead>
                <tr>
                    <th>Placa</th>
                    <th>Marca y Modelo</th>
                    <th>Año</th>
                    <th>Color</th>
                    <th>Citas</th>
                    <th>Reparaciones</th>
                    <th>Acción</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($vehiculos as $vehiculo)
                    <tr>
                        <td><strong>{{ $vehiculo->placa }}</strong></td>
                        <td>{{ $vehiculo->marca }} {{ $vehiculo->modelo }}</td>
                        <td>{{ $vehiculo->anio ?? '—' }}</td>
                        <td>{{ $vehiculo->color ?? '—' }}</td>
                        <td>{{ $vehiculo->citas_count }}</td>
                        <td>{{ $vehiculo->ordenes_reparacion_count }}</td>
                        <td><small title="Se habilitará en el módulo Vehículos (RF03)">Editar vehículo</small></td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif

    <h2>Historial reciente de reparaciones</h2>
    @if ($reparaciones->isEmpty())
        <p>No hay órdenes de reparación registradas para los vehículos de este cliente.</p>
    @else
        <table>
            <thead>
                <tr>
                    <th>Vehículo</th>
                    <th>Falla reportada</th>
                    <th>Estado</th>
                    <th>Total</th>
                    <th>Saldo pendiente</th>
                    <th>Acción</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($reparaciones as $orden)
                    @php
                        $pagado = $orden->pagos_sum_monto ?? 0;
                        $saldo = max(0, $orden->costo_total - $pagado);
                    @endphp
                    <tr>
                        <td><strong>{{ $orden->vehiculo->placa }}</strong></td>
                        <td>{{ $orden->falla_reportada }}</td>
                        <td>{{ str_replace('_', ' ', ucfirst($orden->estado)) }}</td>
                        <td>S/ {{ number_format($orden->costo_total, 2) }}</td>
                        <td>
                            @if ($saldo > 0)
                                <strong>S/ {{ number_format($saldo, 2) }}</strong>
                            @else
                                Pagado
                            @endif
                        </td>
                        <td>
                            @if (in_array($orden->estado, ['pendiente', 'en_reparacion']))
                                <small title="Se habilitará en el módulo Reparaciones (RF04/RF05)">Editar orden</small>
                            @else
                                <small>Cerrada</small>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif

    <div class="acciones">
        @if (auth()->user()->tieneRol('administrador', 'encargado_ventas'))
            <a href="{{ route('clientes.edit', $cliente) }}" role="button">Editar</a>
        @endif

        @if (auth()->user()->tieneRol('administrador'))
            <form method="POST" action="{{ route('clientes.destroy', $cliente) }}"
                onsubmit="return confirm('¿Eliminar a este cliente?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="secondary">Eliminar</button>
            </form>
        @endif
        <a href="{{ route('clientes.index') }}">Volver al listado</a>
    </div>
@endsection