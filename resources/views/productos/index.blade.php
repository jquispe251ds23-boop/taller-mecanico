@extends('layouts.app')

@section('titulo', auth()->user()->tieneRol('cliente') ? 'Catálogo de repuestos' : 'Inventario de productos y repuestos')

@section('contenido')
    @php
        $puedeGestionar = auth()->user()->tieneRol('administrador', 'encargado_ventas');
        $esCliente = auth()->user()->tieneRol('cliente');
    @endphp

    <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:1rem;">
        <h1>{{ $esCliente ? 'Catálogo de repuestos' : 'Inventario' }}</h1>
        @if ($puedeGestionar)
            <a href="{{ route('productos.create') }}" role="button">+ Registrar producto</a>
        @endif
    </div>

    @if (!$esCliente && $totalStockBajo > 0 && !$soloStockBajo)
        <p>
            <strong>Alerta de inventario:</strong>
            Hay {{ $totalStockBajo }} producto(s) con stock bajo o agotado.
            <a href="{{ route('productos.index', ['stock_bajo' => 1]) }}">Ver solo stock bajo</a>
        </p>
    @endif

    <form method="GET" action="{{ route('productos.index') }}">
        <fieldset role="group">
            <input type="search" name="q" value="{{ $q }}" placeholder="Buscar por código, nombre o descripción…">
            <button type="submit">Buscar</button>
            @if ($q !== '' || $soloStockBajo)
                <a href="{{ route('productos.index') }}" role="button" class="secondary">Limpiar</a>
            @endif
        </fieldset>

        @if (!$esCliente)
            <label>
                <input type="checkbox" name="stock_bajo" value="1" @checked($soloStockBajo) onchange="this.form.submit()">
                Mostrar solo productos con stock bajo o agotado
            </label>
        @endif
    </form>

    @if ($productos->isEmpty())
        <p>No se encontraron productos en el inventario.</p>
    @else
        <table>
            <thead>
                <tr>
                    <th>Código</th>
                    <th>Producto</th>
                    <th>{{ $esCliente ? 'Precio' : 'Compra / Venta' }}</th>
                    <th>Stock</th>
                    @if (!$esCliente)
                        <th>Mínimo</th>
                    @endif
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @foreach ($productos as $producto)
                    <tr>
                        <td><strong>{{ $producto->codigo }}</strong></td>
                        <td>
                            {{ $producto->nombre }}
                            @if ($producto->descripcion)
                                <br><small>{{ \Illuminate\Support\Str::limit($producto->descripcion, 55) }}</small>
                            @endif
                        </td>
                        <td>
                            @if ($esCliente)
                                <strong>S/ {{ number_format((float) $producto->precio_venta, 2) }}</strong>
                            @else
                                S/ {{ number_format((float) $producto->precio_compra, 2) }}
                                <br><small>Venta: <strong>S/ {{ number_format((float) $producto->precio_venta, 2) }}</strong></small>
                            @endif
                        </td>
                        <td>
                            <strong>{{ $producto->stock }}</strong>
                            @if ($producto->stock === 0)
                                <br><small><mark>Agotado</mark></small>
                            @elseif (!$esCliente && $producto->tieneStockBajo())
                                <br><small><mark>Stock bajo</mark></small>
                            @endif
                        </td>
                        @if (!$esCliente)
                            <td>{{ $producto->stock_minimo }}</td>
                        @endif
                        <td class="acciones">
                            <a href="{{ route('productos.show', $producto) }}">
                                {{ $esCliente ? 'Ver detalle' : 'Ver / Kardex' }}
                            </a>
                            @if ($puedeGestionar)
                                <a href="{{ route('productos.edit', $producto) }}">Editar</a>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        {{ $productos->links() }}
    @endif
@endsection