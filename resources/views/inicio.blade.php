@extends('layouts.app')

@section('titulo', 'Panel de Inicio')

@section('contenido')
    <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:1rem;">
        <div>
            <h1 style="margin-bottom:0.2rem;">Panel de Control · Taller Mecánico</h1>
            <small>Resumen operativo y financiero al {{ now()->format('d/m/Y H:i') }}</small>
        </div>
        <div class="acciones">
            <a href="{{ route('ordenes.create') }}" role="button">+ Nueva orden</a>
            <a href="{{ route('ventas.create') }}" role="button" class="secondary">+ Venta rápida</a>
        </div>
    </div>

    {{-- Tarjetas KPI principales --}}
    <div class="grid">
        <article>
            <header><strong>Ingresos de hoy</strong></header>
            <h2 style="margin-bottom:0.25rem;">S/ {{ number_format($ingresosHoy, 2) }}</h2>
            <small>
                Reparaciones: S/ {{ number_format($cobrosOrdenesHoy, 2) }} ·
                Mostrador: S/ {{ number_format($ventasMostradorHoy, 2) }}
            </small>
        </article>

        <article>
            <header><strong>Ingresos del mes ({{ now()->translatedFormat('F') }})</strong></header>
            <h2 style="margin-bottom:0.25rem;">S/ {{ number_format($ingresosMes, 2) }}</h2>
            <small>
                Reparaciones: S/ {{ number_format($cobrosOrdenesMes, 2) }} ·
                Mostrador: S/ {{ number_format($ventasMostradorMes, 2) }}
            </small>
        </article>

        <article>
            <header><strong>Órdenes activas en taller</strong></header>
            <h2 style="margin-bottom:0.25rem;">{{ $ordenesActivas }}</h2>
            <small>
                Entregadas acumuladas: {{ (int) ($conteoPorEstado['entregada'] ?? 0) }}
            </small>
        </article>

        <article>
            <header><strong>Alertas de stock bajo</strong></header>
            <h2 style="margin-bottom:0.25rem;">{{ $totalStockBajo }}</h2>
            <small>
                De {{ $resumenGeneral['productos'] }} productos en inventario
            </small>
        </article>
    </div>

    {{-- Barra de resumen de entidades y estados de taller --}}
    <div class="grid">
        <article>
            <header><strong>Estado de órdenes de reparación</strong></header>
            <table>
                <tbody>
                    @foreach ($estados as $clave => $etiqueta)
                        <tr>
                            <td>
                                <a href="{{ route('ordenes.index', ['estado' => $clave]) }}">
                                    {{ $etiqueta }}
                                </a>
                            </td>
                            <td style="text-align:right;">
                                <strong>{{ (int) ($conteoPorEstado[$clave] ?? 0) }}</strong>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </article>

        <article>
            <header><strong>Capacidad y registros del taller</strong></header>
            <table>
                <tbody>
                    <tr>
                        <td><a href="{{ route('clientes.index') }}">Clientes registrados</a></td>
                        <td style="text-align:right;"><strong>{{ $resumenGeneral['clientes'] }}</strong></td>
                    </tr>
                    <tr>
                        <td><a href="{{ route('vehiculos.index') }}">Vehículos registrados</a></td>
                        <td style="text-align:right;"><strong>{{ $resumenGeneral['vehiculos'] }}</strong></td>
                    </tr>
                    <tr>
                        <td><a href="{{ route('tecnicos.index') }}">Técnicos activos</a></td>
                        <td style="text-align:right;"><strong>{{ $resumenGeneral['tecnicos_activos'] }}</strong></td>
                    </tr>
                    <tr>
                        <td><a href="{{ route('productos.index') }}">Ítems en catálogo</a></td>
                        <td style="text-align:right;"><strong>{{ $resumenGeneral['productos'] }}</strong></td>
                    </tr>
                </tbody>
            </table>
        </article>
    </div>

    {{-- Alertas de stock bajo --}}
    @if ($productosStockBajo->isNotEmpty())
        <h2>Repuestos con stock crítico o bajo ({{ $totalStockBajo }})</h2>
        <figure>
            <table>
                <thead>
                    <tr>
                        <th>Código</th>
                        <th>Producto</th>
                        <th>Stock actual</th>
                        <th>Stock mínimo</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($productosStockBajo as $prod)
                        <tr>
                            <td><strong>{{ $prod->codigo }}</strong></td>
                            <td>{{ $prod->nombre }}</td>
                            <td><span class="estado-inactivo">{{ $prod->stock }}</span></td>
                            <td>{{ $prod->stock_minimo }}</td>
                            <td><a href="{{ route('productos.show', $prod) }}">Reabastecer</a></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </figure>
    @endif

    {{-- Últimas órdenes y últimas ventas --}}
    <div class="grid">
        <div>
            <div style="display:flex; justify-content:space-between; align-items:center;">
                <h2>Últimas órdenes</h2>
                <a href="{{ route('ordenes.index') }}">Ver todas</a>
            </div>
            @if ($ordenesRecientes->isEmpty())
                <p>No hay órdenes registradas.</p>
            @else
                <figure>
                    <table>
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Vehículo</th>
                                <th>Estado</th>
                                <th>Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($ordenesRecientes as $orden)
                                <tr>
                                    <td><a href="{{ route('ordenes.show', $orden) }}"><strong>#{{ $orden->id }}</strong></a></td>
                                    <td>
                                        {{ $orden->vehiculo->placa }}
                                        <br><small>{{ $orden->vehiculo->cliente->apellidos }}</small>
                                    </td>
                                    <td>{{ $orden->etiquetaEstado() }}</td>
                                    <td>S/ {{ number_format((float) $orden->costo_total, 2) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </figure>
            @endif
        </div>

        <div>
            <div style="display:flex; justify-content:space-between; align-items:center;">
                <h2>Últimas ventas</h2>
                <a href="{{ route('ventas.index') }}">Ver todas</a>
            </div>
            @if ($ventasRecientes->isEmpty())
                <p>No hay ventas registradas.</p>
            @else
                <figure>
                    <table>
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Cliente</th>
                                <th>Pago</th>
                                <th>Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($ventasRecientes as $venta)
                                <tr>
                                    <td><a href="{{ route('ventas.show', $venta) }}"><strong>#{{ $venta->id }}</strong></a></td>
                                    <td>
                                        {{ $venta->cliente ? $venta->cliente->apellidos : 'Cliente general' }}
                                        <br><small>{{ $venta->created_at->format('d/m H:i') }}</small>
                                    </td>
                                    <td>{{ $venta->etiquetaMetodo() }}</td>
                                    <td>S/ {{ number_format((float) $venta->total, 2) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </figure>
            @endif
        </div>
    </div>
@endsection