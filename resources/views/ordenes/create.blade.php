@extends('layouts.app')

@section('titulo', 'Nueva orden de reparación')

@section('contenido')
    <h1>Abrir orden de reparación</h1>

    <form method="POST" novalidate action="{{ route('ordenes.store') }}">
        @csrf

        <div class="grid">
            <div>
                <label for="vehiculo_id">Vehículo *</label>
                <select id="vehiculo_id" name="vehiculo_id" required @error('vehiculo_id') aria-invalid="true" @enderror>
                    <option value="">— Selecciona un vehículo —</option>
                    @foreach ($vehiculos as $vehiculo)
                        <option value="{{ $vehiculo->id }}" @selected((string) old('vehiculo_id', $vehiculoSeleccionado) === (string) $vehiculo->id)>
                            {{ $vehiculo->placa }} · {{ $vehiculo->marca }} {{ $vehiculo->modelo }}
                            ({{ $vehiculo->cliente->apellidos }}, {{ $vehiculo->cliente->nombres }})
                        </option>
                    @endforeach
                </select>
                @error('vehiculo_id')<small>{{ $message }}</small>@enderror
            </div>

            <div>
                <label for="tecnico_id">Técnico asignado</label>
                <select id="tecnico_id" name="tecnico_id" @error('tecnico_id') aria-invalid="true" @enderror>
                    <option value="">— Sin asignar por ahora —</option>
                    @foreach ($tecnicos as $tecnico)
                        <option value="{{ $tecnico->id }}" @selected((string) old('tecnico_id') === (string) $tecnico->id)>
                            {{ $tecnico->name }}
                        </option>
                    @endforeach
                </select>
                @error('tecnico_id')<small>{{ $message }}</small>@enderror
            </div>
        </div>

        <label for="falla_reportada">Falla reportada por el cliente *</label>
        <textarea id="falla_reportada" name="falla_reportada" rows="3" required
            placeholder="Describe los síntomas o problemas indicados al ingresar el vehículo…" @error('falla_reportada')
            aria-invalid="true" @enderror>{{ old('falla_reportada') }}</textarea>
        @error('falla_reportada')<small>{{ $message }}</small>@enderror

        <div class="grid">
            <div>
                <label for="diagnostico">Diagnóstico preliminar</label>
                <textarea id="diagnostico" name="diagnostico" rows="2"
                    placeholder="Evaluación inicial del taller (opcional)" @error('diagnostico') aria-invalid="true"
                    @enderror>{{ old('diagnostico') }}</textarea>
                @error('diagnostico')<small>{{ $message }}</small>@enderror
            </div>

            <div>
                <label for="costo_mano_obra">Mano de obra inicial (S/)</label>
                <input id="costo_mano_obra" name="costo_mano_obra" type="number" step="0.01" min="0"
                    value="{{ old('costo_mano_obra', '0.00') }}" @error('costo_mano_obra') aria-invalid="true" @enderror>
                @error('costo_mano_obra')<small>{{ $message }}</small>@enderror
            </div>
        </div>

        <div class="acciones">
            <button type="submit">Abrir orden</button>
            <a href="{{ route('ordenes.index') }}">Cancelar</a>
        </div>
    </form>
@endsection