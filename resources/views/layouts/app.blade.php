<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('titulo', 'Inicio') · {{ config('app.name') }}</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@picocss/pico@2/css/pico.min.css">
    <style>
        .aviso-ok {
            border-left: 6px solid #2f7d52;
        }

        .aviso-error {
            border-left: 6px solid #b3261e;
        }

        .acciones {
            display: flex;
            gap: 1rem;
            align-items: center;
        }

        .estado-activo {
            background: #e6f2ea;
            color: #2f7d52;
            padding: 0.15rem 0.45rem;
            border-radius: 4px;
            font-weight: 600;
        }

        .estado-inactivo {
            background: #f6e3e3;
            color: #b3261e;
            padding: 0.15rem 0.45rem;
            border-radius: 4px;
            font-weight: 600;
        }
    </style>
</head>

<body>
    <header class="container">
        <nav>
            <ul>
                <li><strong>{{ config('app.name') }}</strong></li>
            </ul>
            <ul>
                <li><a href="{{ route('inicio') }}">Inicio</a></li>
                <li><a href="{{ route('clientes.index') }}">Clientes</a></li>
                <li><a href="{{ route('tecnicos.index') }}">Técnicos</a></li>
                <li><a href="{{ route('vehiculos.index') }}">Vehículos</a></li>
                <li><a href="{{ route('ordenes.index') }}">Reparaciones</a></li>
                <li><a href="{{ route('ventas.index') }}">Ventas</a></li>
                <li><a href="{{ route('productos.index') }}">Inventario</a></li>
            </ul>
        </nav>
    </header>

    <main class="container">
        @if (session('ok'))
            <article class="aviso-ok">{{ session('ok') }}</article>
        @endif
        @if (session('error'))
            <article class="aviso-error">{{ session('error') }}</article>
        @endif

        @yield('contenido')
    </main>

    <footer class="container">
        <small>DSI406 · Tecnologías Backend · IES Túpac Amaru</small>
    </footer>
</body>

</html>