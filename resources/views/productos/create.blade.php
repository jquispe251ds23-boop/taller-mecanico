@extends('layouts.app')

@section('titulo', 'Registrar producto')

@section('contenido')
    <h1>Registrar producto</h1>

    <form method="POST" novalidate action="{{ route('productos.store') }}">
        @csrf
        @include('productos._form')

        <div class="acciones">
            <button type="submit">Guardar producto</button>
            <a href="{{ route('productos.index') }}">Cancelar</a>
        </div>
    </form>
@endsection