# Evidencias de pruebas — Proyecto 02 JWT

## Pruebas funcionales mediante HTTPS y Bruno

- [x] Status público — HTTP 200.
- [x] Login correcto con credenciales directas — HTTP 200.
- [x] Login incorrecto — HTTP 401.
- [x] Consultar usuario autenticado — HTTP 200.
- [x] Listar estudiantes — HTTP 200.
- [x] Consultar estudiante por ID — HTTP 200.
- [x] Registrar estudiante — HTTP 201.
- [x] Listar materias — HTTP 200.
- [x] Listar matrículas — HTTP 200.
- [x] Estudiante inexistente — HTTP 404.
- [x] Correo duplicado — HTTP 422.
- [x] Identificación duplicada — HTTP 422.
- [x] Campos obligatorios faltantes — HTTP 422.
- [x] Solicitud sin token — HTTP 401.
- [x] Token inválido — HTTP 401.
- [x] Token alterado — HTTP 401.
- [x] Firma inválida — HTTP 401.
- [x] Token expirado — HTTP 401.
- [x] Renovación del token — HTTP 200.
- [x] Logout — HTTP 200.
- [x] Token revocado — HTTP 401.

## Verificaciones automatizadas

- PHPUnit: 11 pruebas aprobadas y 17 aserciones.
- Laravel Pint: 51 archivos aprobados.
- Composer audit: sin alertas de vulnerabilidades.
- Migraciones ejecutadas correctamente.
- 10 rutas API registradas.

## Capturas adjuntas

- 01-Pruebas-automatizadas.png
- 02-Login-JWT-exitoso.png
- 03-Token-expirado.png
- 04-Token-alterado
- 05-Firma-invalida
- 06-Token-revocado
-
-
## Observaciones

Las solicitudes se ejecutaron mediante HTTPS local utilizando Caddy y Bruno. Se obtuvieron los códigos HTTP esperados en las 21 solicitudes.

El inicio de sesión funcionó utilizando credenciales directas de laboratorio. Queda pendiente corregir su ejecución mediante variables de entorno de Bruno.

Se adjuntan tres capturas representativas de las pruebas realizadas.