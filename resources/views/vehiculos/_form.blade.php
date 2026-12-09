<label for="cliente_id">Propietario *</label>
<select id="cliente_id" name="cliente_id" required @error('cliente_id') aria-invalid="true" @enderror>
    <option value="">— Selecciona un cliente —</option>
    @foreach ($clientes as $cliente)
        <option value="{{ $cliente->id }}" @selected((string) old('cliente_id', $vehiculo->cliente_id ?? $clienteSeleccionado ?? '') === (string) $cliente->id)>
            {{ $cliente->apellidos }}, {{ $cliente->nombres }} (DNI: {{ $cliente->dni }})
        </option>
    @endforeach
</select>
@error('cliente_id')<small>{{ $message }}</small>@enderror

<div class="grid">
    <div>
        <label for="placa">Placa *</label>
        <input id="placa" name="placa" type="text" maxlength="10" required placeholder="Ej. ABC-123"
            style="text-transform: uppercase;" value="{{ old('placa', $vehiculo->placa) }}" @error('placa')
            aria-invalid="true" @enderror>
        @error('placa')<small>{{ $message }}</small>@enderror
    </div>

    <div>
        <label for="marca">Marca *</label>
        <input id="marca" name="marca" type="text" maxlength="50" required placeholder="Ej. Toyota"
            value="{{ old('marca', $vehiculo->marca) }}" @error('marca') aria-invalid="true" @enderror>
        @error('marca')<small>{{ $message }}</small>@enderror
    </div>
</div>

<div class="grid">
    <div>
        <label for="modelo">Modelo *</label>
        <input id="modelo" name="modelo" type="text" maxlength="50" required placeholder="Ej. Corolla"
            value="{{ old('modelo', $vehiculo->modelo) }}" @error('modelo') aria-invalid="true" @enderror>
        @error('modelo')<small>{{ $message }}</small>@enderror
    </div>

    <div>
        <label for="anio">Año</label>
        <input id="anio" name="anio" type="number" min="1950" max="{{ date('Y') + 1 }}" placeholder="Ej. 2021"
            value="{{ old('anio', $vehiculo->anio) }}" @error('anio') aria-invalid="true" @enderror>
        @error('anio')<small>{{ $message }}</small>@enderror
    </div>

    <div>
        <label for="color">Color</label>
        <input id="color" name="color" type="text" maxlength="30" placeholder="Ej. Blanco"
            value="{{ old('color', $vehiculo->color) }}" @error('color') aria-invalid="true" @enderror>
        @error('color')<small>{{ $message }}</small>@enderror
    </div>
</div>