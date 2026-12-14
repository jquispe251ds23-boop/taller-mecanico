@extends('layouts.app')

@section('titulo', $producto->codigo . ' · ' . $producto->nombre)

@section('contenido')
    @php
        $puedeGestionar = auth()->user()->tieneRol('administrador', 'encargado_ventas');
        $esCliente = auth()->user()->tieneRol('cliente');
    @endphp

    <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:1rem;">
        <h1>{{ $producto->codigo }} · {{ $producto->nombre }}</h1>
        <div class="acciones">
            @if ($puedeGestionar)
                <a href="{{ route('productos.edit', $producto) }}" role="button">Editar</a>
            @endif

            @if (auth()->user()->tieneRol('administrador') && $producto->movimientosInventario->isEmpty() && ! $producto->detallesReparacion()->exists() && ! $producto->detallesVenta()->exists())
                <form method="POST" action="{{ route('productos.destroy', $producto) }}"
                      onsubmit="return confirm('¿Seguro que deseas eliminar el producto {{ $producto->codigo }}?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="contrast">Eliminar</button>
                </form>
            @endif

            <a href="{{ route('productos.index') }}" role="button" class="secondary">Volver</a>
        </div>
    </div>

    <article>
        <div class="grid">
            <div>
                @if (!$esCliente)
                    <p><strong>Precio de compra:</strong> S/ {{ number_format((float) $producto->precio_compra, 2) }}</p>
                @endif
                <p><strong>Precio de venta:</strong> S/ {{ number_format((float) $producto->precio_venta, 2) }}</p>
                <p><strong>Descripción:</strong> {{ $producto->descripcion ?: 'Sin descripción' }}</p>
            </div>
            <div>
                <p>
                    <strong>Stock actual:</strong> {{ $producto->stock }} unidad(es)
                    @if ($producto->stock === 0)
                        <mark>Agotado</mark>
                    @elseif (!$esCliente && $producto->tieneStockBajo())
                        <mark>Stock bajo</mark>
                    @endif
                </p>
                @if (!$esCliente)
                    <p><strong>Stock mínimo de alerta:</strong> {{ $producto->stock_minimo }} unidad(es)</p>
                    <p><strong>Registrado el:</strong> {{ $producto->created_at->format('d/m/Y H:i') }}</p>
                @endif
            </div>
        </div>
    </article>

    @if ($puedeGestionar)
        <h2>Registrar movimiento de inventario</h2>

        <form method="POST" novalidate action="{{ route('productos.movimientos.store', $producto) }}">
            @csrf
            <div class="grid">
                <div>
                    <label for="tipo">Tipo de movimiento *</label>
                    <select id="tipo" name="tipo" required @error('tipo') aria-invalid="true" @enderror>
                        <option value="entrada" @selected(old('tipo', 'entrada') === 'entrada')>Entrada (+ aumenta stock)</option>
                        <option value="salida" @selected(old('tipo') === 'salida')>Salida (- descuenta stock)</option>
                    </select>
                    @error('tipo')<small>{{ $message }}</small>@enderror
                </div>

                <div>
                    <label for="cantidad">Cantidad *</label>
                    <input id="cantidad" name="cantidad" type="number" min="1" required
                           value="{{ old('cantidad', 1) }}"
                           @error('cantidad') aria-invalid="true" @enderror>
                    @error('cantidad')<small>{{ $message }}</small>@enderror
                </div>

                <div>
                    <label for="motivo">Motivo *</label>
                    <input id="motivo" name="motivo" type="text" maxlength="150" required
                           placeholder="Ej. Compra a proveedor / Ajuste de inventario"
                           value="{{ old('motivo') }}"
                           @error('motivo') aria-invalid="true" @enderror>
                    @error('motivo')<small>{{ $message }}</small>@enderror
                </div>
            </div>

            <button type="submit">Registrar movimiento</button>
        </form>
    @endif

    @if (!$esCliente)
        <h2>Kardex / Historial de movimientos ({{ $producto->movimientosInventario->count() }})</h2>

        @if ($producto->movimientosInventario->isEmpty())
            <p>Este producto aún no tiene movimientos de inventario registrados.</p>
        @else
            <table>
                <thead>
                    <tr>
                        <th>Fecha</th>
                        <th>Tipo</th>
                        <th>Cantidad</th>
                        <th>Motivo</th>
                        <th>Registrado por</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($producto->movimientosInventario as $movimiento)
                        <tr>
                            <td>{{ $movimiento->created_at->format('d/m/Y H:i') }}</td>
                            <td>
                                @if ($movimiento->tipo === 'entrada')
                                    <strong>Entrada (+)</strong>
                                @else
                                    <mark>Salida (-)</mark>
                                @endif
                            </td>
                            <td>{{ $movimiento->cantidad }}</td>
                            <td>{{ $movimiento->motivo }}</td>
                            <td>{{ $movimiento->user?->name ?? 'Sistema' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    @endif
@endsection