@extends('layouts.app')

@section('titulo', 'Editar técnico mecánico')

@section('contenido')
    <h1>Editar técnico mecánico</h1>

    <form method="POST" novalidate action="{{ route('tecnicos.update', $tecnico) }}">
        @csrf
        @method('PUT')
        @include('tecnicos._form')

        <div class="acciones">
            <button type="submit">Guardar cambios</button>
            <a href="{{ route('tecnicos.show', $tecnico) }}">Cancelar</a>
        </div>
    </form>
@endsection