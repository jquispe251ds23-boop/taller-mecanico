<div class="grid">
    <div>
        <label for="codigo">Código *</label>
        <input id="codigo" name="codigo" type="text" maxlength="20" required placeholder="Ej. FIL-001"
            style="text-transform: uppercase;" value="{{ old('codigo', $producto->codigo) }}" @error('codigo')
            aria-invalid="true" @enderror>
        @error('codigo')<small>{{ $message }}</small>@enderror
    </div>

    <div>
        <label for="nombre">Nombre del producto o repuesto *</label>
        <input id="nombre" name="nombre" type="text" maxlength="100" required
            placeholder="Ej. Filtro de aceite Toyota Corolla" value="{{ old('nombre', $producto->nombre) }}"
            @error('nombre') aria-invalid="true" @enderror>
        @error('nombre')<small>{{ $message }}</small>@enderror
    </div>
</div>

<label for="descripcion">Descripción</label>
<textarea id="descripcion" name="descripcion" rows="2"
    placeholder="Marca, compatibilidad o especificaciones técnicas (opcional)" @error('descripcion') aria-invalid="true"
    @enderror>{{ old('descripcion', $producto->descripcion) }}</textarea>
@error('descripcion')<small>{{ $message }}</small>@enderror

<div class="grid">
    <div>
        <label for="precio_compra">Precio de compra (S/) *</label>
        <input id="precio_compra" name="precio_compra" type="number" step="0.01" min="0" required placeholder="0.00"
            value="{{ old('precio_compra', $producto->precio_compra) }}" @error('precio_compra') aria-invalid="true"
            @enderror>
        @error('precio_compra')<small>{{ $message }}</small>@enderror
    </div>

    <div>
        <label for="precio_venta">Precio de venta (S/) *</label>
        <input id="precio_venta" name="precio_venta" type="number" step="0.01" min="0" required placeholder="0.00"
            value="{{ old('precio_venta', $producto->precio_venta) }}" @error('precio_venta') aria-invalid="true"
            @enderror>
        @error('precio_venta')<small>{{ $message }}</small>@enderror
    </div>

    <div>
        <label for="stock">{{ $producto->exists ? 'Stock actual' : 'Stock inicial *' }}</label>
        <input id="stock" name="stock" type="number" min="0" required value="{{ old('stock', $producto->stock) }}"
            @readonly($producto->exists) @error('stock') aria-invalid="true" @enderror>
        @if ($producto->exists)
            <small>El stock se ajusta mediante entradas/salidas en la ficha del producto.</small>
        @endif
        @error('stock')<small>{{ $message }}</small>@enderror
    </div>

    <div>
        <label for="stock_minimo">Stock mínimo de alerta *</label>
        <input id="stock_minimo" name="stock_minimo" type="number" min="0" required
            value="{{ old('stock_minimo', $producto->stock_minimo) }}" @error('stock_minimo') aria-invalid="true"
            @enderror>
        @error('stock_minimo')<small>{{ $message }}</small>@enderror
    </div>
</div>