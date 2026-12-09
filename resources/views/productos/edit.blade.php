@extends('layouts.app')

@section('titulo', 'Editar producto ' . $producto->codigo)

@section('contenido')
    <h1>Editar producto {{ $producto->codigo }}</h1>

    <form method="POST" novalidate action="{{ route('productos.update', $producto) }}">
        @csrf
        @method('PUT')
        @include('productos._form')

        <div class="acciones">
            <button type="submit">Actualizar producto</button>
            <a href="{{ route('productos.show', $producto) }}">Cancelar</a>
        </div>
    </form>
@endsection