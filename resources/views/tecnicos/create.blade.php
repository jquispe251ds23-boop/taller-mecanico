@extends('layouts.app')

@section('titulo', 'Registrar técnico mecánico')

@section('contenido')
    <h1>Registrar técnico mecánico</h1>

    <form method="POST" novalidate action="{{ route('tecnicos.store') }}">
        @csrf
        @include('tecnicos._form')

        <div class="acciones">
            <button type="submit">Guardar</button>
            <a href="{{ route('tecnicos.index') }}">Cancelar</a>
        </div>
    </form>
@endsection