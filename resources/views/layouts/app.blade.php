<!DOCTYPE html>
<html lang="es" data-theme="light">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('titulo', 'Inicio') · {{ config('app.name') }}</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@picocss/pico@2/css/pico.min.css">
    <style>
        :root {
            --guinda-oscuro: #580c15;
            --guinda: #7a1622;
            --guinda-claro: #9b1d2c;
            --guinda-suave: #fdf2f4;
            --fondo-pagina: #f3f4f6;
            --pico-primary: #7a1622;
            --pico-primary-hover: #580c15;
            --pico-primary-focus: rgba(122, 22, 34, 0.25);
            --pico-border-radius: 0.5rem;
        }

        body {
            background-color: var(--fondo-pagina);
            color: #1f2937;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* =========================================================
           BARRA DE NAVEGACIÓN SUPERIOR EN GUINDA
        ========================================================== */
        .topbar-guinda {
            background: linear-gradient(135deg, var(--guinda-oscuro) 0%, var(--guinda) 100%);
            color: #ffffff;
            box-shadow: 0 3px 10px rgba(88, 12, 21, 0.22);
            margin-bottom: 1.75rem;
            padding: 0.45rem 0;
        }

        .topbar-guinda nav {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 0.65rem 1rem;
        }

        .topbar-guinda ul {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 0.35rem;
            margin: 0;
            padding: 0;
        }

        .topbar-guinda li {
            padding: 0.2rem 0;
        }

        .brand-logo {
            color: #ffffff !important;
            font-size: 1.1rem;
            font-weight: 800;
            letter-spacing: 0.02em;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.45rem;
            padding-right: 0.5rem;
        }

        /* Botones de navegación con borde ordenado */
        .nav-menu a {
            color: #fce7ea;
            text-decoration: none;
            font-size: 0.88rem;
            font-weight: 600;
            padding: 0.4rem 0.78rem;
            border-radius: 8px;
            border: 1px solid rgba(255, 255, 255, 0.22);
            background-color: rgba(255, 255, 255, 0.06);
            transition: all 0.18s ease;
        }

        .nav-menu a:hover {
            background-color: rgba(255, 255, 255, 0.2);
            border-color: rgba(255, 255, 255, 0.55);
            color: #ffffff;
            transform: translateY(-1px);
        }

        .nav-menu a.activo {
            background-color: #ffffff;
            color: var(--guinda-oscuro);
            border-color: #ffffff;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.15);
        }

        .usuario-badge {
            background: rgba(0, 0, 0, 0.22);
            border: 1px solid rgba(255, 255, 255, 0.18);
            color: #fce7ea;
            padding: 0.35rem 0.75rem;
            border-radius: 20px;
            font-size: 0.82rem;
        }

        .topbar-guinda nav form {
            margin: 0;
        }

        .btn-salir {
            margin: 0;
            padding: 0.38rem 0.85rem;
            font-size: 0.85rem;
            font-weight: 600;
            border-radius: 8px;
            background-color: #dc2626;
            border: 1px solid #f87171;
            color: #ffffff;
            transition: background 0.18s ease;
        }

        .btn-salir:hover {
            background-color: #b91c1c;
            border-color: #fca5a5;
        }

        /* =========================================================
           TARJETAS, CONTENEDORES Y TABLAS CLARAS
        ========================================================== */
        main.container {
            flex: 1;
        }

        article {
            background-color: #ffffff;
            border: 1px solid #e5e7eb;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(17, 24, 39, 0.04);
        }

        article header {
            background-color: #f9fafb;
            border-bottom: 1px solid #e5e7eb;
            border-radius: 12px 12px 0 0;
            color: #374151;
        }

        h1,
        h2,
        h3 {
            color: #111827;
        }

        table {
            background-color: #ffffff;
            border-radius: 10px;
            overflow: hidden;
            border: 1px solid #e5e7eb;
        }

        thead th {
            background-color: #f8fafc;
            color: #374151;
            font-weight: 700;
            border-bottom: 2px solid #e5e7eb;
        }

        tbody tr:hover {
            background-color: var(--guinda-suave);
        }

        /* =========================================================
           BOTONES CON COLORES SEMÁNTICOS (VER, EDITAR, ELIMINAR)
        ========================================================== */
        [role="button"],
        button[type="submit"] {
            background-color: var(--guinda);
            border-color: var(--guinda);
            color: #ffffff;
            font-weight: 600;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(122, 22, 34, 0.18);
            transition: all 0.18s ease;
        }

        [role="button"]:hover,
        button[type="submit"]:hover {
            background-color: var(--guinda-oscuro);
            border-color: var(--guinda-oscuro);
            transform: translateY(-1px);
        }

        [role="button"].secondary {
            background-color: #0284c7;
            border-color: #0284c7;
            color: #ffffff;
        }

        [role="button"].secondary:hover {
            background-color: #0369a1;
            border-color: #0369a1;
        }

        /* Botones Eliminar en rojo */
        form[action*="destroy"] button,
        button.secondary {
            background-color: #dc2626 !important;
            border-color: #dc2626 !important;
            color: #ffffff !important;
            padding: 0.35rem 0.75rem;
            font-size: 0.85rem;
            margin: 0;
        }

        form[action*="destroy"] button:hover,
        button.secondary:hover {
            background-color: #b91c1c !important;
            border-color: #b91c1c !important;
        }

        /* Enlaces de acción dentro de tablas (Ver / Editar) con estilo botón */
        td.acciones {
            display: flex;
            flex-wrap: wrap;
            gap: 0.45rem;
            align-items: center;
        }

        .acciones {
            display: flex;
            flex-wrap: wrap;
            gap: 0.65rem;
            align-items: center;
        }

        td a[href*="/edit"],
        .acciones a[href*="/edit"]:not([role="button"]) {
            display: inline-block;
            background-color: #f59e0b;
            color: #ffffff !important;
            padding: 0.32rem 0.72rem;
            border-radius: 6px;
            font-size: 0.84rem;
            font-weight: 600;
            text-decoration: none;
            border: 1px solid #d97706;
            transition: background 0.18s ease;
        }

        td a[href*="/edit"]:hover,
        .acciones a[href*="/edit"]:not([role="button"]):hover {
            background-color: #d97706;
        }

        /* Enlaces de Ver / Ficha / Historial en tablas */
        td:last-child a:not([href*="/edit"]):not([role="button"]),
        td a[href*="/clientes/"]:not([href*="/edit"]),
        td a[href*="/vehiculos/"]:not([href*="/edit"]),
        td a[href*="/ordenes/"]:not([href*="/edit"]),
        td a[href*="/ventas/"]:not([href*="/edit"]),
        td a[href*="/productos/"]:not([href*="/edit"]) {
            display: inline-block;
            background-color: #eff6ff;
            color: #1d4ed8 !important;
            padding: 0.32rem 0.72rem;
            border-radius: 6px;
            font-size: 0.84rem;
            font-weight: 600;
            text-decoration: none;
            border: 1px solid #bfdbfe;
            transition: all 0.18s ease;
        }

        td:last-child a:not([href*="/edit"]):not([role="button"]):hover {
            background-color: #2563eb;
            color: #ffffff !important;
            border-color: #2563eb;
        }

        /* =========================================================
           AVISOS Y ETIQUETAS DE ESTADO
        ========================================================== */
        .aviso-ok {
            background-color: #ecfdf5;
            border: 1px solid #a7f3d0;
            border-left: 6px solid #059669;
            color: #065f46;
            font-weight: 500;
        }

        .aviso-error {
            background-color: #fef2f2;
            border: 1px solid #fecaca;
            border-left: 6px solid #dc2626;
            color: #991b1b;
            font-weight: 500;
        }

        .estado-activo {
            background: #d1fae5;
            color: #065f46;
            padding: 0.2rem 0.55rem;
            border-radius: 999px;
            font-size: 0.82rem;
            font-weight: 700;
        }

        .estado-inactivo {
            background: #fee2e2;
            color: #991b1b;
            padding: 0.2rem 0.55rem;
            border-radius: 999px;
            font-size: 0.82rem;
            font-weight: 700;
        }

        footer.container {
            margin-top: 2.5rem;
            padding: 1.2rem 0;
            border-top: 1px solid #e5e7eb;
            color: #6b7280;
            text-align: center;
        }
    </style>
</head>

<body>
    <header class="topbar-guinda">
        <div class="container">
            <nav>
                <ul>
                    <li>
                        <a href="{{ route('inicio') }}" class="brand-logo">
                            🔧 {{ config('app.name') }}
                        </a>
                    </li>
                </ul>

                @auth
                    <ul class="nav-menu">
                        <li>
                            <a href="{{ route('inicio') }}" class="{{ request()->routeIs('inicio') ? 'activo' : '' }}">
                                Inicio
                            </a>
                        </li>

                        @if (auth()->user()->tieneRol('cliente'))
                            <li>
                                <a href="{{ route('vehiculos.index') }}"
                                    class="{{ request()->routeIs('vehiculos.*') ? 'activo' : '' }}">
                                    Mis Vehículos
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('ordenes.index') }}"
                                    class="{{ request()->routeIs('ordenes.*') ? 'activo' : '' }}">
                                    Mis Reparaciones
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('ventas.index') }}"
                                    class="{{ request()->routeIs('ventas.*') ? 'activo' : '' }}">
                                    Mis Compras
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('productos.index') }}"
                                    class="{{ request()->routeIs('productos.*') ? 'activo' : '' }}">
                                    Catálogo
                                </a>
                            </li>
                        @else
                            <li>
                                <a href="{{ route('clientes.index') }}"
                                    class="{{ request()->routeIs('clientes.*') ? 'activo' : '' }}">
                                    Clientes
                                </a>
                            </li>
                            @if (auth()->user()->tieneRol('administrador'))
                                <li>
                                    <a href="{{ route('tecnicos.index') }}"
                                        class="{{ request()->routeIs('tecnicos.*') ? 'activo' : '' }}">
                                        Técnicos
                                    </a>
                                </li>
                                <li>
                                    <a href="{{ route('usuarios.index') }}"
                                        class="{{ request()->routeIs('usuarios.*') ? 'activo' : '' }}">
                                        Usuarios
                                    </a>
                                </li>
                            @endif
                            <li>
                                <a href="{{ route('vehiculos.index') }}"
                                    class="{{ request()->routeIs('vehiculos.*') ? 'activo' : '' }}">
                                    Vehículos
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('ordenes.index') }}"
                                    class="{{ request()->routeIs('ordenes.*') ? 'activo' : '' }}">
                                    Reparaciones
                                </a>
                            </li>
                            @if (auth()->user()->tieneRol('administrador', 'encargado_ventas'))
                                <li>
                                    <a href="{{ route('ventas.index') }}"
                                        class="{{ request()->routeIs('ventas.*') ? 'activo' : '' }}">
                                        Ventas
                                    </a>
                                </li>
                            @endif
                            <li>
                                <a href="{{ route('productos.index') }}"
                                    class="{{ request()->routeIs('productos.*') ? 'activo' : '' }}">
                                    Inventario
                                </a>
                            </li>
                        @endif
                    </ul>

                    <ul>
                        <li>
                            <span class="usuario-badge">
                                {{ auth()->user()->name }} · <strong>{{ auth()->user()->nombreRol() }}</strong>
                            </span>
                        </li>
                        <li>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="btn-salir">Salir</button>
                            </form>
                        </li>
                    </ul>
                @endauth
            </nav>
        </div>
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