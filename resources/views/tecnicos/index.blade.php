@extends('layouts.app')

@section('titulo', 'Técnicos mecánicos')

@section('contenido')
    <hgroup>
        <h1>Técnicos mecánicos</h1>
        <p>{{ $tecnicos->total() }} técnicos encontrados</p>
    </hgroup>

    <form method="GET" action="{{ route('tecnicos.index') }}">
        <div class="grid">
            <input type="search" name="buscar" value="{{ $buscar }}" placeholder="Nombre, correo o celular">
            <select name="especialidad">
                <option value="">Todas las especialidades</option>
                @foreach (\App\Models\User::ESPECIALIDADES as $esp)
                    <option value="{{ $esp }}" @selected($especialidad === $esp)>{{ $esp }}</option>
                @endforeach
            </select>
            <select name="estado">
                <option value="activos" @selected($estado === 'activos')>Activos</option>
                <option value="inactivos" @selected($estado === 'inactivos')>Inactivos</option>
                <option value="todos" @selected($estado === 'todos')>Todos</option>
            </select>
            <button type="submit">Filtrar</button>
        </div>
    </form>

    <p><a href="{{ route('tecnicos.create') }}" role="button">
            + Registrar técnico</a></p>

    <table>
        <thead>
            <tr>
                <th>Nombre</th>
                <th>Especialidad</th>
                <th>Celular</th>
                <th>Correo</th>
                <th>Órdenes</th>
                <th>Estado</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            @forelse ($tecnicos as $tecnico)
                <tr>
                    <td><strong>{{ $tecnico->name }}</strong></td>
                    <td>{{ $tecnico->especialidad ?? 'Sin asignar' }}</td>
                    <td>{{ $tecnico->telefono ?? '—' }}</td>
                    <td>{{ $tecnico->email }}</td>
                    <td>{{ $tecnico->ordenes_asignadas_count }}</td>
                    <td><x-estado :activo="$tecnico->activo" /></td>
                    <td>
                        <a href="{{ route('tecnicos.show', $tecnico) }}">Ver</a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7">No se encontraron técnicos.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    {{ $tecnicos->links() }}
@endsection