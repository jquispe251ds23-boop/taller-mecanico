@extends('layouts.app')

@section('titulo', 'Inventario de productos y repuestos')

@section('contenido')
    <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:1rem;">
        <h1>Inventario</h1>
        <a href="{{ route('productos.create') }}" role="button">+ Registrar producto</a>
    </div>

    @if ($totalStockBajo > 0 && !$soloStockBajo)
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

        <label>
            <input type="checkbox" name="stock_bajo" value="1" @checked($soloStockBajo) onchange="this.form.submit()">
            Mostrar solo productos con stock bajo o agotado
        </label>
    </form>

    @if ($productos->isEmpty())
        <p>No se encontraron productos en el inventario.</p>
    @else
        <table>
            <thead>
                <tr>
                    <th>Código</th>
                    <th>Producto</th>
                    <th>Compra / Venta</th>
                    <th>Stock</th>
                    <th>Mínimo</th>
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
                            S/ {{ number_format((float) $producto->precio_compra, 2) }}
                            <br><small>Venta: <strong>S/ {{ number_format((float) $producto->precio_venta, 2) }}</strong></small>
                        </td>
                        <td>
                            <strong>{{ $producto->stock }}</strong>
                            @if ($producto->stock === 0)
                                <br><small><mark>Agotado</mark></small>
                            @elseif ($producto->tieneStockBajo())
                                <br><small><mark>Stock bajo</mark></small>
                            @endif
                        </td>
                        <td>{{ $producto->stock_minimo }}</td>
                        <td class="acciones">
                            <a href="{{ route('productos.show', $producto) }}">Ver / Kardex</a>
                            <a href="{{ route('productos.edit', $producto) }}">Editar</a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        {{ $productos->links() }}
    @endif
@endsection