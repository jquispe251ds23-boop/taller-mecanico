@extends('layouts.app')

@section('titulo', 'Nueva venta de mostrador')

@section('contenido')
    <h1>Registrar venta de mostrador</h1>

    <form method="POST" novalidate action="{{ route('ventas.store') }}">
        @csrf

        <div class="grid">
            <div>
                <label for="cliente_id">Cliente (opcional)</label>
                <select id="cliente_id" name="cliente_id" @error('cliente_id') aria-invalid="true" @enderror>
                    <option value="">— Cliente general (Venta directa sin registro) —</option>
                    @foreach ($clientes as $cliente)
                        <option value="{{ $cliente->id }}" @selected((string) old('cliente_id', $clienteSeleccionado) === (string) $cliente->id)>
                            {{ $cliente->apellidos }}, {{ $cliente->nombres }} (DNI: {{ $cliente->dni }})
                        </option>
                    @endforeach
                </select>
                @error('cliente_id')<small>{{ $message }}</small>@enderror
            </div>

            <div>
                <label for="metodo_pago">Método de pago *</label>
                <select id="metodo_pago" name="metodo_pago" required @error('metodo_pago') aria-invalid="true" @enderror>
                    @foreach ($metodosPago as $clave => $etiqueta)
                        <option value="{{ $clave }}" @selected(old('metodo_pago', 'efectivo') === $clave)>
                            {{ $etiqueta }}
                        </option>
                    @endforeach
                </select>
                @error('metodo_pago')<small>{{ $message }}</small>@enderror
            </div>
        </div>

        <div class="grid">
            <div>
                <label for="producto_id">Producto inicial *</label>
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
        </div>

        <div class="acciones">
            <button type="submit">Registrar venta</button>
            <a href="{{ route('ventas.index') }}">Cancelar</a>
        </div>
    </form>
@endsection