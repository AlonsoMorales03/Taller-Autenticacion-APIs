# Proyecto 05: HTTP Basic Authentication

Requiere PHP 8.4.1 o posterior para las versiones fijadas en `composer.lock`, Composer y SQLite. En Windows, si `php` apunta a 8.3, usá PHP 8.4 de Herd explícitamente.

## Preparación local

1. Ejecutá `composer install` con PHP 8.4. Copiá `.env.example` a `.env` solo si no existe; generá `APP_KEY` con `php artisan key:generate` solo si está vacía.
2. Creá `database/database.sqlite` solo si no existe y ejecutá `php artisan migrate`. No uses `migrate:fresh` sobre datos existentes.
3. En `.env`, configurá localmente `DEMO_USER_PASSWORD` con una contraseña de laboratorio. Ejecutá `php artisan db:seed` solo en una base nueva: los seeders agregan registros y `UserSeeder` actualiza la contraseña de los usuarios existentes. No compartas `.env`.
4. Los usuarios de laboratorio son `admin@example.test` y `usuario@example.test`.

## HTTPS local (pendiente de verificación en este equipo)

Instalá [Caddy](https://caddyserver.com/docs/install) y confiá en su autoridad local siguiendo [sus instrucciones](https://caddyserver.com/docs/automatic-https#local-https). Desde este directorio, en terminales separadas ejecutá `php artisan serve --host=127.0.0.1 --port=8005` y `caddy run --config Caddyfile`. La configuración propuesta atiende únicamente en loopback en `https://localhost:8443` y reenvía al puerto 8005 local. Comprobá que ambos puertos estén libres. No desactives la validación del certificado; si el cliente no confía en la CA, instalala en su almacén de confianza según su documentación. No expongas el puerto HTTP interno.

En el equipo de desarrollo, Caddy fue bloqueado por una directiva de Windows y Herd no quedó operativo al intentar iniciarlo; esta configuración aún no se probó. No desactives la política para evitar el bloqueo. La alternativa es configurar un sitio exclusivo en [Herd para Windows](https://herd.laravel.com/docs/windows/sites/securing-sites), usando PHP 8.4 y HTTPS, sin modificar los sitios de otros integrantes. Actualizá la URL local en Bruno y Postman solo después de verificar el certificado y el sitio.

Abrí `Bruno/API Academica - 05 Basic Auth` en Bruno y seleccioná el entorno `Local`. `baseUrl` incluye `/api`; cargá la contraseña como secreto local, sin guardarla en archivos compartidos. Configurá `estudianteId`, `correoNuevo`, `correoExistente`, `identificacionNueva` e `identificacionExistente` según los datos de la base; usá valores nuevos para registrar y valores existentes para probar duplicados. Probá la identidad con cada usuario cambiando `email`. Las solicitudes modifican la base real de laboratorio y el registro exitoso necesita valores nuevos en cada ejecución.

La exportación individual `Postman/05-Basic-Auth.postman_collection.json` se generó con el conversor oficial de Bruno; configurá sus variables en un entorno privado de Postman. Falta confirmar el nombre exigido por el profesor y ejecutar ambas colecciones por HTTPS.

## Endpoints

`GET /api/status` es público. `GET /api/me`, `GET /api/estudiantes`, `GET /api/estudiantes/{id}`, `POST /api/estudiantes`, `GET /api/materias` y `GET /api/matriculas` requieren Basic Auth. `/api/me` devuelve únicamente id, nombre y correo.

## Pruebas y seguridad

`php artisan test` utiliza SQLite en memoria según `phpunit.xml`; hay pruebas de credenciales, rutas académicas y validaciones. En la última ejecución pasaron 6 pruebas con 68 aserciones, Pint y `composer audit`. La verificación HTTPS real, la ejecución de las colecciones y las capturas todavía están pendientes.

Base64 es codificación, no cifrado. HTTPS protege las credenciales durante el transporte. Basic envía credenciales en cada solicitud; no genera un token de sesión propio ni tiene un logout equivalente a revocar un token. Es simple e interoperable, pero requiere TLS, protección de credenciales en el cliente y controles adicionales como limitación de intentos. Cambiar una contraseña invalida intentos posteriores que la usen.

Referencias: [RFC 7617](https://www.rfc-editor.org/rfc/rfc7617), [Laravel middleware](https://laravel.com/docs/13.x/middleware), [Laravel hashing](https://laravel.com/docs/13.x/hashing), [Caddy HTTPS local](https://caddyserver.com/docs/automatic-https#local-https).

---

<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

## About Laravel

Laravel is a web application framework with expressive, elegant syntax. We believe development must be an enjoyable and creative experience to be truly fulfilling. Laravel takes the pain out of development by easing common tasks used in many web projects, such as:

- [Simple, fast routing engine](https://laravel.com/docs/routing).
- [Powerful dependency injection container](https://laravel.com/docs/container).
- Multiple back-ends for [session](https://laravel.com/docs/session) and [cache](https://laravel.com/docs/cache) storage.
- Expressive, intuitive [database ORM](https://laravel.com/docs/eloquent).
- Database agnostic [schema migrations](https://laravel.com/docs/migrations).
- [Robust background job processing](https://laravel.com/docs/queues).
- [Real-time event broadcasting](https://laravel.com/docs/broadcasting).

Laravel is accessible, powerful, and provides tools required for large, robust applications.

## Learning Laravel

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework.

In addition, [Laracasts](https://laracasts.com) contains thousands of video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

You can also watch bite-sized lessons with real-world projects on [Laravel Learn](https://laravel.com/learn), where you will be guided through building a Laravel application from scratch while learning PHP fundamentals.

## Agentic Development

Laravel's predictable structure and conventions make it ideal for AI coding agents like Claude Code, Cursor, and GitHub Copilot. Install [Laravel Boost](https://laravel.com/docs/ai) to supercharge your AI workflow:

```bash
composer require laravel/boost --dev

php artisan boost:install
```

Boost provides your agent 15+ tools and skills that help agents build Laravel applications while following best practices.

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
