@extends('layouts.app')

@section('titulo', 'Registrar vehículo')

@section('contenido')
    <h1>Registrar vehículo</h1>

    <form method="POST" novalidate action="{{ route('vehiculos.store') }}">
        @csrf
        @include('vehiculos._form')

        <div class="acciones">
            <button type="submit">Guardar vehículo</button>
            <a href="{{ route('vehiculos.index') }}">Cancelar</a>
        </div>
    </form>
@endsection