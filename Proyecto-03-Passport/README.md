# Proyecto 03 — Laravel Passport

API académica protegida con OAuth 2.0 mediante Laravel Passport 13.12.0. El cliente público **Sistema de Biblioteca** utiliza Authorization Code con PKCE S256; no se habilita Password Grant.

## Requisitos

- PHP 8.3 o superior con `curl`, `mbstring`, `openssl`, `pdo_sqlite`, `sodium`, `sqlite3` y `zip`.
- Composer, SQLite y Caddy.

La extensión `sodium` es requerida por las dependencias criptográficas actuales de Passport. En Windows con PHP 8.4 puede habilitarse en `php.ini` con `extension=php_sodium.dll`.

## Instalación local

Desde una clonación nueva, entre en `Proyecto-03-Passport` y ejecute:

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

La siembra crea `admin@example.test` y `biblioteca@example.test` usando esa
contraseña ficticia. Antes de instalar dependencias, confirme que PHP dispone de
`sodium` con `php -m | Select-String sodium`. En Windows puede habilitarse
`extension=php_sodium.dll` en el `php.ini` activo.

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

El Caddyfile publica tanto `https://passport.localhost` como
`https://localhost`; ambos nombres terminan en los dos procesos Laravel. Para
que el navegador confíe en la CA local, debe instalarse explícitamente la raíz
generada por Caddy en el almacén de confianza del usuario o ejecutarse
`caddy trust` con los permisos correspondientes. Revise la huella antes de
aceptarla. No se debe ignorar el error TLS ni usar opciones equivalentes a `-k`.

Si se instaló la CA únicamente para esta actividad, puede retirarse después
desde PowerShell con el mismo usuario mediante:

```powershell
certutil -user -delstore Root "EF17320B60AAFA58ED6B4F2C22A8218E72FE1301"
```

Esta orden elimina solo la huella indicada de `CurrentUser\Root`; no debe
ejecutarse contra el almacén global ni contra otra huella.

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
composer validate
git diff --check
```

La suite incluye emisión real mediante Authorization Code + PKCE, comprobación de S256 y `state`, uso de `/api/me`, refresh, revocación, autenticación web, respuestas 401/403, scopes y validaciones académicas.

## Colecciones Bruno y Postman

La colección principal está en `../Bruno/Passport`. Después de clonar:

```powershell
Copy-Item ..\Bruno\Passport\environments\Local.example.bru `
  ..\Bruno\Passport\environments\Local.bru
```

Complete los valores únicamente en `Local.bru`, que está ignorado por Git. La
colección incluye Authorization Code con PKCE, pruebas académicas, respuestas
200/201/401/403/404/422, scopes, refresh, expiración y revocación. Para ejecutar
por CLI sin desactivar TLS use la CA explícita:

```powershell
npx.cmd --yes @usebruno/cli@latest run . -r --env Local `
  --cacert C:\ruta\a\root.crt --ignore-truststore
```

La exportación compatible con Postman 2.1 está en
`../Postman/Passport.postman_collection.json`. Sus variables sensibles están
vacías; asígnelas en un ambiente local y no exporte sus valores actuales.

## Actores del flujo

- **Propietario del recurso:** la persona usuaria que inicia sesión y autoriza.
- **Cliente OAuth:** Sistema de Biblioteca, cliente público sin secreto.
- **Servidor de autorización:** Laravel Passport, que autentica, obtiene el
  consentimiento y emite los tokens.
- **Servidor de recursos:** las rutas `/api/*` protegidas por `auth:api` y
  scopes.
- **Access token:** autorización limitada, temporal y revocable para actuar en
  nombre de la persona usuaria.

Los diez criterios comparativos y las respuestas a las preguntas 5 y 6 están
en `APORTES.md`.

## Evidencias

Los reportes reales y sanitizados se guardan en
`../Comparacion/Evidencias/03-Passport`. Las trece capturas automáticas y las
comprobaciones opcionales de Bruno Desktop se enumeran allí; ningún reporte
contiene encabezados Authorization, tokens, contraseñas ni claves privadas.

## Laravel Boost

Boost se utilizó durante el desarrollo, pero no participa en autenticación,
emisión de tokens ni ejecución de la entrega. Para evitar publicar herramientas
de asistentes se retiraron su dependencia `require-dev`, `.agents/`, `.claude/`,
`.mcp.json`, `boost.json` y las reglas generadas. Se conservaron literalmente
las instrucciones originales de `AGENTS.md` y `CLAUDE.md`.

## Referencias

- [Laravel 13 — Passport](https://laravel.com/docs/13.x/passport)
- [Laravel Passport](https://github.com/laravel/passport)
- [OAuth 2.0 — RFC 6749](https://www.rfc-editor.org/rfc/rfc6749)
- [PKCE — RFC 7636](https://www.rfc-editor.org/rfc/rfc7636)
- [Caddy — Automatic HTTPS](https://caddyserver.com/docs/automatic-https)
