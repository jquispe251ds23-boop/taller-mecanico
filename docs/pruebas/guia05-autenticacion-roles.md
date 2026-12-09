# Pruebas de autenticación y roles (Guía 05)

Fecha: 09/12/2026 · Responsable: JUAN CARLOS QUISPE CUSIHUAMAN

| Caso | Acción | Resultado esperado | RF / RN | Resultado | Observación |
|------|--------|--------------------|---------|-----------|-------------|
| CP01 | Ingresar como `admin@taller.test` con `password` | Inicio con «Administrador» y botón Salir | RF01 | OK | |
| CP02 | Contraseña equivocada | «Correo o contraseña incorrectos.» y conserva el correo | RF01 | OK | |
| CP03 | Correo que no existe | El mismo mensaje del CP02 | RF01 | OK | |
| CP04 | Enviar el formulario `/login` vacío | Dos mensajes de campo obligatorio | RF01 | OK | |
| CP05 | Seis intentos fallidos seguidos | 429 Too Many Requests (`throttle:5,1`) | RF01 | OK | |
| CP06 | Sin sesión, abrir `/clientes` | Redirige a `/login` y, al ingresar, vuelve a `/clientes` | RF03 | OK | |
| CP07 | Con sesión, abrir `/login` | Redirige al panel de inicio `/` | RF01 | OK | |
| CP08 | Pulsar Salir y luego abrir `/clientes` | Pide ingresar otra vez | RF01 | OK | |
| CP09 | Encargado de ventas (`ventas@taller.test`): registrar cliente | Se registra con aviso verde | RF04, RF03 | OK | |
| CP10 | Encargado de ventas: abrir `/tecnicos` y `/usuarios` | 403 · Acceso denegado en ambas | RF03 | OK | |
| CP11 | Encargado de ventas: ficha de cliente | Ve Editar, sin botón Eliminar | RF07, RF03 | OK | |
| CP12 | Técnico mecánico (`mecanico@taller.test`): abrir `/clientes` y una ficha | Lectura sin Registrar, Editar ni Eliminar | RF05, RF03 | OK | |
| CP13 | Técnico mecánico: escribir `/clientes/create` | 403 · Acceso denegado | RF03 | OK | |
| CP14 | Admin: eliminar un cliente sin vehículos/órdenes | Se elimina con aviso verde | RF07 | OK | |
| CP15 | Admin: crear usuario con clave de 3 caracteres | «La contraseña debe tener al menos 8 caracteres.» | RF02 | OK | |
| CP16 | Admin: crear usuario y entrar con él | Ingresa y ve solo los módulos permitidos para su rol | RF02 | OK | |
| CP17 | Admin: editar un usuario sin escribir clave | Sigue entrando con la clave anterior | RF02 | OK | |
| CP18 | Admin: cambiar su propio rol o eliminarse | Error «No puedes cambiar tu propio rol.» / sin botón Eliminar | RF02 | OK | |
| CP19 | `php artisan route:list -v --path=clientes` | `RolMiddleware` con los roles de la matriz | RF03 | OK | |