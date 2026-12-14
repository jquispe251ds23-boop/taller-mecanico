@extends('layouts.app')

@section('titulo', $esCliente ? 'Mi Portal' : 'Panel de Inicio')

@section('contenido')
    @if ($esCliente)
        {{-- =========================================================
        PORTAL DEL CLIENTE (rol: cliente)
        ========================================================== --}}
        <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:1rem;">
            <div>
                <h1 style="margin-bottom:0.2rem;">Bienvenido, {{ auth()->user()->name }}</h1>
                <small>
                    @if ($cliente)
                        DNI: {{ $cliente->dni }} · Teléfono: {{ $cliente->telefono ?? 'Sin registrar' }}
                    @else
                        Cuenta pendiente de vincular a ficha de cliente
                    @endif
                </small>
            </div>
            <div class="acciones">
                <a href="{{ route('productos.index') }}" role="button">Ver catálogo de repuestos</a>
            </div>
        </div>

        @if (!$cliente)
            <article class="aviso-error">
                Tu usuario aún no está vinculado a un registro de cliente en el taller. Comunícate con recepción o administración.
            </article>
        @else
            {{-- Resumen rápido del cliente --}}
            <div class="grid">
                <article>
                    <header><strong>Mis vehículos</strong></header>
                    <h2 style="margin-bottom:0.25rem;">{{ $misVehiculos->count() }}</h2>
                    <small><a href="{{ route('vehiculos.index') }}">Ver detalle de vehículos</a></small>
                </article>

                <article>
                    <header><strong>Reparaciones registradas</strong></header>
                    <h2 style="margin-bottom:0.25rem;">{{ $misOrdenes->count() }}</h2>
                    <small>
                        En curso: {{ $misOrdenes->whereNotIn('estado', ['entregada', 'cancelada'])->count() }}
                    </small>
                </article>

                <article>
                    <header><strong>Compras en mostrador</strong></header>
                    <h2 style="margin-bottom:0.25rem;">{{ $misVentas->count() }}</h2>
                    <small><a href="{{ route('ventas.index') }}">Ver historial de compras</a></small>
                </article>
            </div>

            {{-- Mis vehículos --}}
            <h2>Mis vehículos registrados</h2>
            @if ($misVehiculos->isEmpty())
                <p>No tienes vehículos registrados en el taller.</p>
            @else
                <figure>
                    <table>
                        <thead>
                            <tr>
                                <th>Placa</th>
                                <th>Marca y Modelo</th>
                                <th>Año</th>
                                <th>Color</th>
                                <th>Reparaciones</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($misVehiculos as $vehiculo)
                                <tr>
                                    <td><strong>{{ $vehiculo->placa }}</strong></td>
                                    <td>{{ $vehiculo->marca }} {{ $vehiculo->modelo }}</td>
                                    <td>{{ $vehiculo->anio ?? '—' }}</td>
                                    <td>{{ $vehiculo->color ?? '—' }}</td>
                                    <td>{{ $vehiculo->ordenes_reparacion_count }}</td>
                                    <td><a href="{{ route('vehiculos.show', $vehiculo) }}">Ver historial</a></td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </figure>
            @endif

            {{-- Mis órdenes de reparación --}}
            <h2>Estado de mis reparaciones</h2>
            @if ($misOrdenes->isEmpty())
                <p>No tienes órdenes de reparación registradas.</p>
            @else
                <figure>
                    <table>
                        <thead>
                            <tr>
                                <th>Orden</th>
                                <th>Vehículo</th>
                                <th>Falla reportada</th>
                                <th>Estado</th>
                                <th>Total</th>
                                <th>Saldo pendiente</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($misOrdenes as $orden)
                                @php
                                    $pagado = (float) ($orden->pagos_sum_monto ?? 0);
                                    $saldo = max(0, (float) $orden->costo_total - $pagado);
                                @endphp
                                <tr>
                                    <td><strong>#{{ $orden->id }}</strong></td>
                                    <td>{{ $orden->vehiculo->placa }}</td>
                                    <td>{{ $orden->falla_reportada }}</td>
                                    <td>{{ $orden->etiquetaEstado() }}</td>
                                    <td>S/ {{ number_format((float) $orden->costo_total, 2) }}</td>
                                    <td>
                                        @if ($saldo > 0)
                                            <strong>S/ {{ number_format($saldo, 2) }}</strong>
                                        @else
                                            <span class="estado-activo">Pagado</span>
                                        @endif
                                    </td>
                                    <td><a href="{{ route('ordenes.show', $orden) }}">Ver detalle</a></td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </figure>
            @endif

            {{-- Mis últimas compras --}}
            <h2>Mis últimas compras en mostrador</h2>
            @if ($misVentas->isEmpty())
                <p>No tienes compras directas registradas.</p>
            @else
                <figure>
                    <table>
                        <thead>
                            <tr>
                                <th>Compra</th>
                                <th>Fecha</th>
                                <th>Ítems</th>
                                <th>Método de pago</th>
                                <th>Total</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($misVentas as $venta)
                                <tr>
                                    <td><strong>#{{ $venta->id }}</strong></td>
                                    <td>{{ $venta->created_at->format('d/m/Y H:i') }}</td>
                                    <td>{{ $venta->detalles_count }}</td>
                                    <td>{{ $venta->etiquetaMetodo() }}</td>
                                    <td>S/ {{ number_format((float) $venta->total, 2) }}</td>
                                    <td><a href="{{ route('ventas.show', $venta) }}">Ver comprobante</a></td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </figure>
            @endif
        @endif

    @else
        {{-- =========================================================
        PANEL DEL TALLER (administrador, encargado_ventas, tecnico_mecanico)
        ========================================================== --}}
        <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:1rem;">
            <div>
                <h1 style="margin-bottom:0.2rem;">Panel de Control · Taller Mecánico</h1>
                <small>Resumen operativo al {{ now()->format('d/m/Y H:i') }}</small>
            </div>
            @if (auth()->user()->tieneRol('administrador', 'encargado_ventas'))
                <div class="acciones">
                    <a href="{{ route('ordenes.create') }}" role="button">+ Nueva orden</a>
                    <a href="{{ route('ventas.create') }}" role="button" class="secondary">+ Venta rápida</a>
                </div>
            @endif
        </div>

        {{-- Tarjetas KPI principales --}}
        {{-- Tarjetas KPI principales --}}
        <div class="grid">
            @if (auth()->user()->tieneRol('administrador', 'encargado_ventas'))
                <article style="border-top: 4px solid #059669;">
                    <header><strong>Ingresos de hoy</strong></header>
                    <h2 style="margin-bottom:0.25rem; color:#059669;">S/ {{ number_format($ingresosHoy, 2) }}</h2>
                    <small>
                        Reparaciones: S/ {{ number_format($cobrosOrdenesHoy, 2) }} ·
                        Mostrador: S/ {{ number_format($ventasMostradorHoy, 2) }}
                    </small>
                </article>

                <article style="border-top: 4px solid #0284c7;">
                    <header><strong>Ingresos del mes ({{ now()->translatedFormat('F') }})</strong></header>
                    <h2 style="margin-bottom:0.25rem; color:#0284c7;">S/ {{ number_format($ingresosMes, 2) }}</h2>
                    <small>
                        Reparaciones: S/ {{ number_format($cobrosOrdenesMes, 2) }} ·
                        Mostrador: S/ {{ number_format($ventasMostradorMes, 2) }}
                    </small>
                </article>
            @endif

            <article style="border-top: 4px solid #7a1622;">
                <header><strong>Órdenes activas en taller</strong></header>
                <h2 style="margin-bottom:0.25rem; color:#7a1622;">{{ $ordenesActivas }}</h2>
                <small>
                    Entregadas acumuladas: {{ (int) ($conteoPorEstado['entregada'] ?? 0) }}
                </small>
            </article>

            <article style="border-top: 4px solid #d97706;">
                <header><strong>Alertas de stock bajo</strong></header>
                <h2 style="margin-bottom:0.25rem; color:#d97706;">{{ $totalStockBajo }}</h2>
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
                        @if (auth()->user()->tieneRol('administrador'))
                            <tr>
                                <td><a href="{{ route('tecnicos.index') }}">Técnicos activos</a></td>
                                <td style="text-align:right;"><strong>{{ $resumenGeneral['tecnicos_activos'] }}</strong></td>
                            </tr>
                        @endif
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
                                <td>
                                    <a href="{{ route('productos.show', $prod) }}">
                                        {{ auth()->user()->tieneRol('administrador', 'encargado_ventas') ? 'Reabastecer' : 'Ver ficha' }}
                                    </a>
                                </td>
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

            @if (auth()->user()->tieneRol('administrador', 'encargado_ventas'))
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
            @endif
        </div>
    @endif
@endsection