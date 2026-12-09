# Sistema de gestión de reparaciones e inventario para un taller mecánico automotriz

Proyecto integrador de DSI406 Tecnología Backend (Laravel + PostgreSQL).

## Requisitos
- PHP 8.3 o superior con pdo_pgsql
- Composer 2 y PostgreSQL

## Instalación
1. git clone https://github.com/jquispe251ds23-boop/taller-mecanico.git
2. cd taller-mecanico
3. composer install
4. copy .env.example .env   (y completar DB_PASSWORD)
5. php artisan key:generate
6. Crear la base de datos taller_mecanico en PostgreSQL
7. php artisan migrate
8. php artisan serve

Autor: JUAN CARLOS QUISPE CUSIHUAMAN

## Datos de prueba
Comando: `php artisan migrate:fresh --seed`

| Usuario | Rol | Contraseña |
| :--- | :--- | :--- |
| admin@taller.test | administrador | password |
| mecanico@taller.test | tecnico_mecanico | password |
| ventas@taller.test | encargado_ventas | password |
| cliente@taller.test | cliente | password |

## Seguridad y Control de Acceso (Guía 05)

### Cuentas de prueba (`php artisan migrate:fresh --seed`)
Contraseña para todas las cuentas: `password`

| Usuario | Correo | Rol (`rol`) |
|---------|--------|-------------|
| Dueño Administrador | `admin@taller.test` | `administrador` |
| Maestro Mecánico | `mecanico@taller.test` | `tecnico_mecanico` |
| Encargado Ventas | `ventas@taller.test` | `encargado_ventas` |
| Cliente Prueba | `cliente@taller.test` | `cliente` |

### Matriz de permisos por rol

| Acción / Módulo | Administrador | Técnico mecánico | Encargado de ventas |
|-----------------|:-------------:|:----------------:|:-------------------:|
| Iniciar y cerrar sesión (`/login`, `/logout`) | ✔ | ✔ | ✔ |
| Panel de Inicio (`/`) | ✔ | ✔ | ✔ |
| Clientes y Vehículos (ver listado y ficha) | ✔ | ✔ | ✔ |
| Clientes y Vehículos (crear, editar) | ✔ | ✖ | ✔ |
| Clientes y Vehículos (eliminar) | ✔ | ✖ | ✖ |
| Órdenes de Reparación (ver, editar diagnóstico y repuestos) | ✔ | ✔ | ✔ |
| Órdenes de Reparación (crear, registrar pagos, eliminar) | ✔ | ✖ | ✔ |
| Ventas de Mostrador (ver, crear, gestionar ítems) | ✔ | ✖ | ✔ |
| Ventas de Mostrador (anular venta) | ✔ | ✖ | ✖ |
| Inventario / Kardex (ver catálogo y registrar movimientos) | ✔ | ✔ | ✔ |
| Inventario / Kardex (crear, editar, eliminar productos) | ✔ | ✖ | ✔ |
| Técnicos Mecánicos y Usuarios del Sistema | ✔ | ✖ | ✖ |