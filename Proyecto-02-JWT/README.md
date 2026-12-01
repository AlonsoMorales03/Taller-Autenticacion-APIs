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


# Proyecto 02 — API académica con JWT

## Requisitos e instalación
PHP 8.3+ compatible con las dependencias instaladas (entorno de trabajo PHP 8.4), extensiones sodium y pdo_sqlite, Composer, SQLite, Bruno y Caddy. Desde Proyecto-02-JWT, ejecutar `composer install`, copiar `.env.example` a `.env` si no existe, ejecutar `php artisan key:generate` y `php artisan jwt:secret`. Crear `database/database.sqlite` si no existe. Configurar DB_CONNECTION=sqlite, CACHE_STORE=database y DEMO_USER_PASSWORD con una contraseña ficticia local. Ejecutar `php artisan migrate --seed` y `php artisan config:clear`.

Configurar JWT_TTL=60, JWT_REFRESH_TTL=20160, JWT_ALGO=HS256 y JWT_BLACKLIST_ENABLED=true. La renovación de este proyecto exige token todavía válido; después de expirar debe iniciarse sesión nuevamente. El refresh invalida el token anterior. No publicar claves ni .env.

## HTTPS local
Ejecutar `php artisan serve --host=127.0.0.1 --port=8002` y en otra terminal `caddy reverse-proxy --from https://localhost:8443 --to 127.0.0.1:8002 --internal-certs`. Instalar la CA local de Caddy como confiable con `caddy trust` si es necesario. Si Bruno no usa el almacén del sistema, importar el certificado público de la CA en su configuración de confianza. No desactivar la validación TLS. Utilizar https://localhost:8443 como baseUrl.

## Endpoints
| Método | Ruta | Acceso |
|---|---|---|
| GET | /api/status | Público |
| POST | /api/login | Público, limitado a 10 solicitudes/minuto |
| GET | /api/me | Bearer JWT |
| POST | /api/logout | Bearer JWT |
| POST | /api/refresh | Bearer JWT vigente |
| GET | /api/estudiantes | Bearer JWT |
| GET | /api/estudiantes/{id} | Bearer JWT |
| POST | /api/estudiantes | Bearer JWT |
| GET | /api/materias | Bearer JWT |
| GET | /api/matriculas | Bearer JWT |

Login recibe email y password; devuelve access_token, token_type y expires_in. Los claims mínimos son sub, iat y exp. El algoritmo HS256 utiliza una clave secreta simétrica; la firma no cifra el contenido. El middleware delega la validación criptográfica a JWT Auth y rechaza credenciales ausentes, inválidas, expiradas o revocadas. La contraseña del usuario se almacena con hashing de Laravel. La lista de revocación usa el almacenamiento de caché de base de datos; por tanto, esta solución no es completamente stateless. No se implementan roles diferenciados; el HTTP 403 por permisos insuficientes no aplica a este diseño.

## Pruebas y evidencia
Colección Bruno: `../Bruno/JWT`. Colección Postman: `../Postman/JWT.postman_collection.json`. Configurar variables locales y credenciales de prueba; no guardar tokens en Git. Verificar las respuestas reales con la lista de pruebas de la colección y guardar capturas redactadas en `../Comparacion/Evidencias/02-JWT/`. Ejecutar `php artisan test`, `php artisan migrate:status`, `php artisan route:list --path=api`, `vendor/bin/pint --test` (Windows: `.\vendor\bin\pint.bat --test`) y `composer audit`. Los resultados deben registrarse después de ejecutar, no se afirman aquí.

## Referencias
- https://laravel.com/docs/13.x/authentication
- https://packagist.org/packages/php-open-source-saver/jwt-auth
- https://github.com/PHP-Open-Source-Saver/jwt-auth/blob/main/docs/quick-start.md
- https://github.com/PHP-Open-Source-Saver/jwt-auth/blob/main/docs/auth-guard.md
- https://www.rfc-editor.org/rfc/rfc7519
- https://caddyserver.com/docs/automatic-https

