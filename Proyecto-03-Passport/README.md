# Proyecto 03 — Laravel Passport

API académica protegida con OAuth 2.0 mediante Laravel Passport 13.12.0. El cliente público **Sistema de Biblioteca** utiliza Authorization Code con PKCE S256; no se habilita Password Grant.

## Requisitos

- PHP 8.3 o superior con `curl`, `mbstring`, `openssl`, `pdo_sqlite`, `sodium`, `sqlite3` y `zip`.
- Composer, SQLite y Caddy.

La extensión `sodium` es requerida por las dependencias criptográficas actuales de Passport. En Windows con PHP 8.4 puede habilitarse en `php.ini` con `extension=php_sodium.dll`.

## Instalación local

```powershell
composer install
Copy-Item .env.example .env
php artisan key:generate
New-Item -ItemType File database/database.sqlite -ErrorAction SilentlyContinue
php artisan migrate --seed
php artisan passport:keys
php artisan oauth:setup-library-client
```

Configure `DEMO_USER_PASSWORD` en `.env` con una contraseña ficticia. No use una contraseña real ni confirme `.env`, SQLite o `storage/oauth-*.key` en Git.

El comando `oauth:setup-library-client` es idempotente: crea o actualiza un cliente público sin secreto, con los grants `authorization_code` y `refresh_token`, y registra exactamente `https://passport.localhost/oauth/callback`.

## HTTPS local

El `Caddyfile` usa certificados de la CA interna de Caddy y balancea dos procesos PHP. Los dos procesos evitan el bloqueo del servidor PHP monohilo de Windows cuando el callback demostrativo intercambia el código contra `/oauth/token`.

```powershell
# Terminal 1
php artisan serve --host=127.0.0.1 --port=8000 --no-reload

# Terminal 2
php artisan serve --host=127.0.0.1 --port=8001 --no-reload

# Terminal 3
caddy run --config Caddyfile
```

Para que el navegador confíe en `https://passport.localhost`, un administrador debe instalar la CA local de esa instancia con `caddy trust`. No se debe ignorar el error TLS ni usar opciones equivalentes a `-k`.

El cliente HTTP de la demostración también valida TLS. Configure en el `.env` local la ruta absoluta al `root.crt` generado por Caddy:

```dotenv
OAUTH_CA_CERTIFICATE="C:/ruta/local/caddy/pki/authorities/local/root.crt"
```

Esta ruta es local y no debe confirmarse en Git.

## Flujo OAuth

1. `GET /oauth/redirect` genera un `state` aleatorio y un `code_verifier` de 128 caracteres.
2. El reto se calcula como `BASE64URL(SHA-256(code_verifier))` y se envía con `code_challenge_method=S256`.
3. Passport exige una sesión web. El login usa CSRF, rate limiting y regeneración del identificador de sesión.
4. La persona usuaria revisa y acepta los scopes en una vista Blade de consentimiento.
5. Passport devuelve el código únicamente a la redirect URI registrada.
6. `GET /oauth/callback` compara `state` con `hash_equals` y canjea el código junto con el `code_verifier`, sin client secret.
7. Los tokens se mantienen en la sesión cifrada del demostrador y nunca se muestran en HTML.
8. El access token se presenta como `Authorization: Bearer <token>` al consumir la API.

PKCE se eligió porque Sistema de Biblioteca se modela como cliente público y no puede proteger de forma confiable un client secret. S256 reduce el riesgo de que un código interceptado pueda canjearse por tokens.

## Scopes

| Scope | Operación |
|---|---|
| `estudiantes:read` | Listar y consultar estudiantes. |
| `estudiantes:write` | Registrar estudiantes. |
| `materias:read` | Listar materias. |
| `matriculas:read` | Listar matrículas. |

Un token válido sin el scope necesario recibe `403 Forbidden`. Un token ausente, inválido, expirado o revocado recibe `401 Unauthorized`.

## Rutas principales

| Método | Ruta | Protección |
|---|---|---|
| GET | `/api/status` | Pública |
| GET | `/api/me` | `auth:api` |
| POST | `/api/logout` | `auth:api` |
| GET | `/api/estudiantes` | `estudiantes:read` |
| GET | `/api/estudiantes/{id}` | `estudiantes:read` |
| POST | `/api/estudiantes` | `estudiantes:write` |
| GET | `/api/materias` | `materias:read` |
| GET | `/api/matriculas` | `matriculas:read` |
| GET | `/login` | Pública / sesión web |
| GET | `/oauth/demo` | Demostrador local |
| GET | `/oauth/redirect` | Inicio PKCE |
| GET | `/oauth/callback` | Redirect URI registrada |
| GET | `/oauth/authorize` | Passport / sesión web |
| POST | `/oauth/token` | Passport |

## Expiración, renovación y revocación

- Access token: 15 minutos.
- Refresh token: 30 días.
- Renovación: `POST /oauth/token` con `grant_type=refresh_token`, `client_id` y `refresh_token`. Los clientes públicos no envían client secret.
- Revocación: `POST /api/logout` revoca en una transacción el access token actual y el refresh token asociado.
- Los registros expirados o revocados pueden eliminarse periódicamente con `php artisan passport:purge`.

## Pruebas y calidad

```powershell
php artisan migrate:status
php artisan route:list --path=api
php artisan test
.\vendor\bin\pint.bat
.\vendor\bin\pint.bat --test
composer audit
```

La suite incluye emisión real mediante Authorization Code + PKCE, comprobación de S256 y `state`, uso de `/api/me`, refresh, revocación, autenticación web, respuestas 401/403, scopes y validaciones académicas.

## Laravel Boost

Boost no participa en autenticación, emisión de tokens ni ejecución productiva. Los siguientes elementos son exclusivamente herramientas de desarrollo y no son necesarios para la entrega funcional:

- Dependencia `laravel/boost` en `require-dev`.
- `.agents/`, `.claude/`, `.mcp.json` y `boost.json`.
- Reglas generadas en `AGENTS.md` y `CLAUDE.md`.

Se conservan provisionalmente porque las instrucciones locales solicitaron instalar Boost. Passport, sus migraciones, controladores, configuración, vistas, rutas, pruebas y `Caddyfile` sí forman parte de la implementación funcional.

## Referencias

- [Laravel 13 — Passport](https://laravel.com/docs/13.x/passport)
- [Laravel Passport](https://github.com/laravel/passport)
- [OAuth 2.0 — RFC 6749](https://www.rfc-editor.org/rfc/rfc6749)
- [PKCE — RFC 7636](https://www.rfc-editor.org/rfc/rfc7636)
- [Caddy — Automatic HTTPS](https://caddyserver.com/docs/automatic-https)
