@extends('layouts.app')

@section('titulo', 'Registrar cliente')

@section('contenido')
    <h1>Registrar cliente</h1>

    <form method="POST" action="{{ route('clientes.store') }}" novalidate>
        @csrf
        @include('clientes._form')

        <hr>
        <h3>Vehículo inicial (opcional)</h3>
        <p><small>Si el cliente ingresa con su vehículo al taller, regístralo aquí mismo.</small></p>

        <div class="grid">
            <label>Placa
                <input name="placa" value="{{ old('placa') }}" maxlength="10"
                       placeholder="Ej. X1A-234"
                       @error('placa') aria-invalid="true" @enderror>
                @error('placa') <small>{{ $message }}</small> @enderror
            </label>
            <label>Marca
                <input name="marca" value="{{ old('marca') }}"
                       placeholder="Ej. Toyota"
                       @error('marca') aria-invalid="true" @enderror>
                @error('marca') <small>{{ $message }}</small> @enderror
            </label>
            <label>Modelo
                <input name="modelo" value="{{ old('modelo') }}"
                       placeholder="Ej. Hilux"
                       @error('modelo') aria-invalid="true" @enderror>
                @error('modelo') <small>{{ $message }}</small> @enderror
            </label>
        </div>

        <div class="grid">
            <label>Año
                <input type="number" name="anio" value="{{ old('anio') }}"
                       placeholder="Ej. 2021"
                       @error('anio') aria-invalid="true" @enderror>
                @error('anio') <small>{{ $message }}</small> @enderror
            </label>
            <label>Color
                <input name="color" value="{{ old('color') }}"
                       placeholder="Ej. Blanco"
                       @error('color') aria-invalid="true" @enderror>
                @error('color') <small>{{ $message }}</small> @enderror
            </label>
        </div>

        <div class="acciones">
            <button type="submit">Guardar</button>
            <a href="{{ route('clientes.index') }}">Cancelar</a>
        </div>
    </form>
@endsection