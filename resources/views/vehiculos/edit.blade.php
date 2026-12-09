@extends('layouts.app')

@section('titulo', 'Editar vehículo ' . $vehiculo->placa)

@section('contenido')
    <h1>Editar vehículo {{ $vehiculo->placa }}</h1>

    <form method="POST" novalidate action="{{ route('vehiculos.update', $vehiculo) }}">
        @csrf
        @method('PUT')
        @include('vehiculos._form')

        <div class="acciones">
            <button type="submit">Actualizar vehículo</button>
            <a href="{{ route('vehiculos.show', $vehiculo) }}">Cancelar</a>
        </div>
    </form>
@endsection