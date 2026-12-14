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

| Acción / Módulo | Administrador | Encargado de ventas | Técnico mecánico | Cliente |
|-----------------|:-------------:|:-------------------:|:----------------:|:-------:|
| Iniciar y cerrar sesión (`/login`, `/logout`) | ✔ | ✔ | ✔ | ✔ |
| Panel de Inicio (`/`) | KPIs completos | KPIs operativos | Panel de taller | Portal del Cliente |
| Clientes (ver listado y ficha) | ✔ | ✔ | ✔ | ✖ (`403`) |
| Clientes (crear, editar) | ✔ | ✔ | ✖ | ✖ (`403`) |
| Clientes (eliminar) | ✔ | ✖ | ✖ | ✖ (`403`) |
| Vehículos (ver listado y ficha) | ✔ | ✔ | ✔ | Solo los suyos |
| Vehículos (crear) | ✔ | ✔ | ✖ | ✖ (`403`) |
| Vehículos (editar ficha técnica) | ✔ | ✔ | ✔ | ✖ (`403`) |
| Vehículos (eliminar) | ✔ | ✖ | ✖ | ✖ (`403`) |
| Órdenes de Reparación (ver) | ✔ | ✔ | ✔ | Solo las suyas |
| Órdenes de Reparación (crear, registrar pagos) | ✔ | ✔ | ✖ | ✖ (`403`) |
| Órdenes de Reparación (editar diagnóstico y repuestos) | ✔ | ✔ | ✔ | ✖ (`403`) |
| Órdenes de Reparación (eliminar) | ✔ | ✖ | ✖ | ✖ (`403`) |
| Ventas de Mostrador (ver) | ✔ | ✔ | ✖ (`403`) | Solo sus compras |
| Ventas de Mostrador (crear y gestionar ítems) | ✔ | ✔ | ✖ (`403`) | ✖ (`403`) |
| Ventas de Mostrador (anular venta) | ✔ | ✖ | ✖ (`403`) | ✖ (`403`) |
| Inventario / Catálogo (ver productos y stock) | ✔ | ✔ | ✔ | ✔ |
| Inventario / Catálogo (crear, editar, Kardex) | ✔ | ✔ | ✖ (`403`) | ✖ (`403`) |
| Inventario / Catálogo (eliminar productos) | ✔ | ✖ | ✖ (`403`) | ✖ (`403`) |
| Técnicos Mecánicos y Usuarios del Sistema | ✔ | ✖ (`403`) | ✖ (`403`) | ✖ (`403`) |