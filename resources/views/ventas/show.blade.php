@extends('layouts.app')

@section('titulo', 'Venta #' . $venta->id)

@section('contenido')
    @php
        $puedeGestionar = auth()->user()->tieneRol('administrador', 'encargado_ventas');
        $esCliente = auth()->user()->tieneRol('cliente');
    @endphp

    <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:1rem;">
        <h1>Comprobante de Venta #{{ $venta->id }}</h1>
        <div class="acciones">
            @if (auth()->user()->tieneRol('administrador'))
                <form method="POST" action="{{ route('ventas.destroy', $venta) }}"
                    onsubmit="return confirm('¿Seguro que deseas anular la venta #{{ $venta->id }}? Se devolverá todo el stock al inventario.');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="contrast">Anular venta</button>
                </form>
            @endif

            <a href="{{ route('ventas.index') }}" role="button" class="secondary">Volver al listado</a>
        </div>
    </div>

    <article>
        <div class="grid">
            <div>
                <p><strong>Cliente:</strong>
                    @if ($venta->cliente)
                        @if ($esCliente)
                            {{ $venta->cliente->apellidos }}, {{ $venta->cliente->nombres }}
                        @else
                            <a href="{{ route('clientes.show', $venta->cliente) }}">
                                {{ $venta->cliente->apellidos }}, {{ $venta->cliente->nombres }}
                            </a>
                        @endif
                        (DNI: {{ $venta->cliente->dni }})
                    @else
                        Cliente general (Mostrador)
                    @endif
                </p>
                <p><strong>Atendido por:</strong> {{ $venta->user?->name ?? 'Sistema' }}</p>
                <p><strong>Fecha y hora:</strong> {{ $venta->created_at->format('d/m/Y H:i') }}</p>
            </div>
            <div>
                <p><strong>Cantidad de líneas:</strong> {{ $venta->detalles->count() }}</p>
                <p><strong>Método de pago:</strong> {{ $venta->etiquetaMetodo() }}</p>
                <p><strong>Total a pagar:</strong> <strong>S/ {{ number_format((float) $venta->total, 2) }}</strong></p>
            </div>
        </div>
    </article>

    @if ($puedeGestionar)
        <h2>Agregar más productos a esta venta</h2>

        <form method="POST" novalidate action="{{ route('ventas.detalles.store', $venta) }}">
            @csrf
            <div class="grid">
                <div>
                    <label for="producto_id">Producto *</label>
                    <select id="producto_id" name="producto_id" required @error('producto_id') aria-invalid="true" @enderror>
                        <option value="">— Selecciona un producto con stock —</option>
                        @foreach ($productosDisponibles as $prod)
                            <option value="{{ $prod->id }}" @selected((string) old('producto_id') === (string) $prod->id)>
                                {{ $prod->codigo }} · {{ $prod->nombre }} (S/ {{ number_format((float) $prod->precio_venta, 2) }} ·
                                Stock: {{ $prod->stock }})
                            </option>
                        @endforeach
                    </select>
                    @error('producto_id')<small>{{ $message }}</small>@enderror
                </div>

                <div>
                    <label for="cantidad">Cantidad *</label>
                    <input id="cantidad" name="cantidad" type="number" min="1" required value="{{ old('cantidad', 1) }}"
                        @error('cantidad') aria-invalid="true" @enderror>
                    @error('cantidad')<small>{{ $message }}</small>@enderror
                </div>

                <div style="display:flex; align-items:end;">
                    <button type="submit">+ Agregar producto</button>
                </div>
            </div>
        </form>
    @endif

    <h2>Detalle de productos ({{ $venta->detalles->count() }})</h2>

    <figure>
        <table>
            <thead>
                <tr>
                    <th>Código</th>
                    <th>Producto</th>
                    <th>Cantidad</th>
                    <th>Precio unit.</th>
                    <th>Subtotal</th>
                    @if ($puedeGestionar)
                        <th></th>
                    @endif
                </tr>
            </thead>
            <tbody>
                @foreach ($venta->detalles as $detalle)
                    <tr>
                        <td><strong>{{ $detalle->producto->codigo }}</strong></td>
                        <td>{{ $detalle->producto->nombre }}</td>
                        <td>{{ $detalle->cantidad }}</td>
                        <td>S/ {{ number_format((float) $detalle->precio_unitario, 2) }}</td>
                        <td><strong>S/ {{ number_format($detalle->subtotal(), 2) }}</strong></td>
                        @if ($puedeGestionar)
                            <td>
                                @if ($venta->detalles->count() > 1)
                                    <form method="POST" action="{{ route('ventas.detalles.destroy', [$venta, $detalle]) }}"
                                        onsubmit="return confirm('¿Quitar {{ $detalle->producto->nombre }} y devolver {{ $detalle->cantidad }} unidad(es) al inventario?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="secondary">Quitar</button>
                                    </form>
                                @endif
                            </td>
                        @endif
                    </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr>
                    <th colspan="4" style="text-align:right;">Total venta:</th>
                    <th colspan="{{ $puedeGestionar ? 2 : 1 }}"><strong>S/ {{ number_format((float) $venta->total, 2) }}</strong></th>
                </tr>
            </tfoot>
        </table>
    </figure>
@endsection