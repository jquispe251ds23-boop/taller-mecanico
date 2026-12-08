@extends('layouts.app')

@section('titulo', $tecnico->name)

@section('contenido')
    <hgroup>
        <h1>{{ $tecnico->name }}</h1>
        <p>{{ $tecnico->especialidad ?? 'Sin especialidad asignada' }} ·
            <x-estado :activo="$tecnico->activo" />
        </p>
    </hgroup>

    <article>
        <p><strong>Correo electrónico:</strong> {{ $tecnico->email }}</p>
        <p><strong>Celular:</strong> {{ $tecnico->telefono ?? 'No registrado' }}</p>
        <p><strong>Rol en sistema:</strong> Técnico mecánico</p>
    </article>

    <h2>Últimas órdenes de reparación asignadas</h2>
    @if ($ordenes->isEmpty())
        <p>No tiene órdenes de reparación asignadas.</p>
    @else
        <table>
            <thead>
                <tr>
                    <th>Ingreso</th>
                    <th>Vehículo</th>
                    <th>Cliente</th>
                    <th>Estado</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($ordenes as $orden)
                    <tr>
                        <td>{{ $orden->created_at?->format('d/m/Y H:i') ?? '—' }}</td>
                        <td><strong>{{ $orden->vehiculo?->placa }}</strong> · {{ $orden->vehiculo?->marca }}
                            {{ $orden->vehiculo?->modelo }}
                        </td>
                        <td>{{ $orden->vehiculo?->cliente?->apellidos }}, {{ $orden->vehiculo?->cliente?->nombres }}</td>
                        <td>{{ ucfirst(str_replace('_', ' ', $orden->estado)) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif

    <div class="acciones">
        <a href="{{ route('tecnicos.edit', $tecnico) }}" role="button">Editar</a>

        <form method="POST" action="{{ route('tecnicos.estado', $tecnico) }}"
            onsubmit="return confirm('¿Seguro que deseas {{ $tecnico->activo ? 'desactivar' : 'reactivar' }} a este técnico mecánico?');">
            @csrf
            @method('PATCH')
            <button type="submit" class="{{ $tecnico->activo ? 'secondary' : '' }}">
                {{ $tecnico->activo ? 'Desactivar técnico' : 'Reactivar técnico' }}
            </button>
        </form>

        <a href="{{ route('tecnicos.index') }}">Volver al listado</a>
    </div>
@endsection