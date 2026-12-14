@extends('layouts.app')

@section('titulo', auth()->user()->tieneRol('cliente') ? 'Mis reparaciones' : 'Órdenes de reparación')

@section('contenido')
    <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:1rem;">
        <h1>{{ auth()->user()->tieneRol('cliente') ? 'Mis reparaciones' : 'Órdenes de reparación' }}</h1>
        @if (auth()->user()->tieneRol('administrador', 'encargado_ventas'))
            <a href="{{ route('ordenes.create') }}" role="button">+ Nueva orden</a>
        @endif
    </div>

    <form method="GET" action="{{ route('ordenes.index') }}">
        <div class="grid">
            <input type="search" name="q" value="{{ $q }}" placeholder="Buscar por # orden, placa, cliente o falla…">

            <select name="estado" onchange="this.form.submit()">
                <option value="">— Todos los estados —</option>
                @foreach ($estados as $clave => $etiqueta)
                    <option value="{{ $clave }}" @selected($estadoSeleccionado === $clave)>
                        {{ $etiqueta }}
                    </option>
                @endforeach
            </select>

            <div class="acciones">
                <button type="submit">Filtrar</button>
                @if ($q !== '' || $estadoSeleccionado !== '')
                    <a href="{{ route('ordenes.index') }}" role="button" class="secondary">Limpiar</a>
                @endif
            </div>
        </div>
    </form>

    @if ($ordenes->isEmpty())
        <p>No se encontraron órdenes de reparación.</p>
    @else
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Fecha</th>
                    <th>Vehículo / Propietario</th>
                    <th>Falla reportada</th>
                    <th>Técnico</th>
                    <th>Estado</th>
                    <th>Total / Saldo</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @foreach ($ordenes as $orden)
                    @php
                        $pagado = (float) ($orden->pagos_sum_monto ?? 0);
                        $saldo = max(0, (float) $orden->costo_total - $pagado);
                    @endphp
                    <tr>
                        <td><strong>#{{ $orden->id }}</strong></td>
                        <td>{{ $orden->created_at->format('d/m/Y') }}</td>
                        <td>
                            <a href="{{ route('vehiculos.show', $orden->vehiculo) }}">
                                <strong>{{ $orden->vehiculo->placa }}</strong>
                            </a>
                            ({{ $orden->vehiculo->marca }} {{ $orden->vehiculo->modelo }})
                            <br><small>{{ $orden->vehiculo->cliente->apellidos }}, {{ $orden->vehiculo->cliente->nombres }}</small>
                        </td>
                        <td>{{ \Illuminate\Support\Str::limit($orden->falla_reportada, 55) }}</td>
                        <td>{{ $orden->tecnico?->name ?? 'Sin asignar' }}</td>
                        <td>
                            @if ($orden->estado === 'pendiente')
                                <mark>{{ $orden->etiquetaEstado() }}</mark>
                            @else
                                {{ $orden->etiquetaEstado() }}
                            @endif
                        </td>
                        <td>
                            <strong>S/ {{ number_format((float) $orden->costo_total, 2) }}</strong>
                            @if ($saldo > 0)
                                <br><small>Saldo: S/ {{ number_format($saldo, 2) }}</small>
                            @elseif ((float) $orden->costo_total > 0)
                                <br><small>Pagado</small>
                            @endif
                        </td>
                        <td class="acciones">
                            <a href="{{ route('ordenes.show', $orden) }}">
                                {{ auth()->user()->tieneRol('cliente') ? 'Ver detalle' : 'Gestionar' }}
                            </a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        {{ $ordenes->links() }}
    @endif
@endsection