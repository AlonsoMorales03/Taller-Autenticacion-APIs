# API Académica — Laravel Sanctum

## 1. Información general

- **Curso:** Tecnologías y Sistemas Web III (ITI-621).
- **Actividad:** Taller práctico de implementación de cinco mecanismos de autenticación en APIs REST con Laravel 13.
- **Proyecto:** 01 — Laravel Sanctum.
- **Integrante:** 1.
- **Responsable:** Alonso Morales.

## 2. Descripción del proyecto

El proyecto consiste en una API REST para la gestión académica de una institución educativa, utilizando Laravel Sanctum como mecanismo de autenticación mediante tokens personales de acceso.

La API permite consultar estudiantes, materias y matrículas, además de registrar nuevos estudiantes. Las rutas académicas están protegidas mediante el middleware `auth:sanctum`, por lo que únicamente pueden ser utilizadas por consumidores autenticados.

El mecanismo permite iniciar sesión, generar tokens personales, consultar la identidad del usuario autenticado y revocar individualmente las credenciales de acceso.

## 3. Tecnologías utilizadas

- Laravel Framework 13.44.1.
- PHP 8.5.
- Laravel Sanctum.
- SQLite.
- Composer.
- Visual Studio Code.
- Git y GitHub Desktop.
- Bruno.
- PHPUnit.
- Laravel Pint.
- Caddy como proxy HTTPS local.

## 4. Requisitos de instalación

- PHP compatible con Laravel 13.
- Composer.
- Git o GitHub Desktop.
- Extensiones PDO, SQLite y OpenSSL habilitadas.
- Bruno para realizar las pruebas de la API.
- Caddy para establecer una conexión HTTPS local.

## 5. Instalación y configuración

### 5.1. Clonar el repositorio

Clonar el repositorio `Taller-Autenticacion-APIs` mediante GitHub Desktop e ingresar a la carpeta correspondiente al proyecto:

```powershell
cd Proyecto-01-Sanctum
```

### 5.2. Instalar las dependencias

```powershell
composer install
```

### 5.3. Configurar las variables de entorno

Si el archivo `.env` todavía no existe, ejecutar:

```powershell
Copy-Item .env.example .env
php artisan key:generate
```

Configurar las siguientes variables:

```dotenv
APP_NAME=api-academica-sanctum
APP_ENV=local
APP_DEBUG=true
APP_URL=https://localhost:8443

DB_CONNECTION=sqlite

DEMO_USER_PASSWORD=
```

Asignar localmente una contraseña ficticia de laboratorio a `DEMO_USER_PASSWORD`.

No compartir ni subir el archivo `.env` al repositorio.

### 5.4. Configurar la base de datos

```powershell
if (!(Test-Path database/database.sqlite)) {
    New-Item database/database.sqlite -ItemType File
}
```

Ejecutar las migraciones y cargar los datos de prueba:

```powershell
php artisan config:clear
php artisan migrate --seed
```

La base de datos inicial contiene:

| Recurso | Cantidad |
|---|---:|
| Usuarios | 2 |
| Estudiantes | 10 |
| Materias | 5 |
| Matrículas | 15 |

Los usuarios de prueba son:

- admin@example.test
- usuario@example.test

Ambos utilizan la contraseña configurada localmente mediante `DEMO_USER_PASSWORD`.

### 5.5. Ejecutar el servidor Laravel

```powershell
php artisan serve --host=127.0.0.1 --port=8001
```

### 5.6. Configurar HTTPS

Instalar Caddy en Windows, si todavía no está disponible:

```powershell
winget install --id CaddyServer.Caddy -e
```

Abrir una nueva terminal y ejecutar:

```powershell
caddy reverse-proxy --from https://localhost:8443 --to 127.0.0.1:8001 --internal-certs
```

Confiar únicamente en el certificado local generado por la instalación propia de Caddy.

Mantener ambos servidores activos durante las pruebas.

La URL base de la API será:

```text
https://localhost:8443/api
```

## 6. Modelo de datos

La API utiliza las siguientes tablas principales:

- `users`: usuarios autorizados para consumir la API.
- `estudiantes`: información de los estudiantes.
- `materias`: información de las materias académicas.
- `matriculas`: relación entre estudiantes y materias.
- `personal_access_tokens`: almacenamiento de tokens personales de Sanctum.

Las relaciones académicas se implementan mediante Eloquent ORM.

Un estudiante puede tener muchas matrículas y una materia puede estar asociada a muchas matrículas. Cada matrícula pertenece a un estudiante y a una materia.

## 7. Implementación de Laravel Sanctum

Laravel Sanctum permite autenticar consumidores de una API mediante tokens personales de acceso.

El modelo User utiliza el trait:

```php
use Laravel\Sanctum\HasApiTokens;
```

Este componente permite generar y gestionar los tokens asociados a cada usuario.

Las rutas protegidas utilizan el middleware:

```php
auth:sanctum
```

La lógica de autenticación está separada de los controladores académicos mediante el archivo:

```text
app/Http/Controllers/Api/AuthController.php
```

## 8. Ciclo de vida del token

### 8.1. Generación

El usuario envía su correo electrónico y contraseña al endpoint `/api/login`.

El servidor verifica la contraseña mediante el sistema de hashing de Laravel.

Cuando las credenciales son correctas, se genera un token personal mediante:

```php
$user->createToken(
    'bruno-token',
    ['*'],
    now()->addHour()
)->plainTextToken;
```

El token tiene una vigencia de una hora.

### 8.2. Utilización

El cliente presenta el token mediante el encabezado HTTP:

```http
Authorization: Bearer <token>
```

Sanctum valida la credencial y permite el acceso a las rutas protegidas cuando el token es válido y no ha expirado.

### 8.3. Expiración

Los tokens generados mediante el inicio de sesión tienen una vigencia de 3600 segundos.

Cuando un token expira, deja de permitir el acceso a los recursos protegidos y el servidor devuelve HTTP 401.

### 8.4. Revocación

El endpoint `/api/logout` elimina exclusivamente el token utilizado en la solicitud.

Esto permite cerrar una sesión sin afectar los demás tokens activos del mismo usuario.

## 9. Endpoints disponibles

| Método | Endpoint | Acceso |
|---|---|---|
| GET | /api/status | Público |
| POST | /api/login | Público |
| GET | /api/me | Protegido |
| POST | /api/logout | Protegido |
| GET | /api/estudiantes | Protegido |
| GET | /api/estudiantes/{id} | Protegido |
| POST | /api/estudiantes | Protegido |
| GET | /api/materias | Protegido |
| GET | /api/matriculas | Protegido |

## 10. Ejemplo de autenticación

### Solicitud

```http
POST /api/login
Accept: application/json
Content-Type: application/json
```

```json
{
    "email": "admin@example.test",
    "password": "<contraseña-local>"
}
```

### Respuesta exitosa

```json
{
    "message": "Autenticacion exitosa.",
    "token_type": "Bearer",
    "access_token": "<token-generado>",
    "expires_in": 3600,
    "data": {
        "id": 1,
        "name": "Administrador",
        "email": "admin@example.test"
    }
}
```

## 11. Pruebas funcionales en Bruno

Se realizaron las siguientes pruebas manuales para comprobar el funcionamiento de la API.

| N.º | Caso de prueba | HTTP obtenido |
|---:|---|---:|
| 1 | Inicio de sesión correcto | 200 |
| 2 | Inicio de sesión incorrecto | 401 |
| 3 | Consultar usuario autenticado | 200 |
| 4 | Listar estudiantes | 200 |
| 5 | Consultar estudiante por ID | 200 |
| 6 | Registrar estudiante | 201 |
| 7 | Listar materias | 200 |
| 8 | Listar matrículas | 200 |
| 9 | Consultar estudiante inexistente | 404 |
| 10 | Registrar correo duplicado | 422 |
| 11 | Registrar identificación duplicada | 422 |
| 12 | Registrar estudiante sin campos obligatorios | 422 |
| 13 | Acceder sin token | 401 |
| 14 | Acceder con token inválido | 401 |
| 15 | Acceder con token expirado | 401 |
| 16 | Generar token A | 200 |
| 17 | Generar token B | 200 |
| 18 | Revocar token A | 200 |
| 19 | Acceder con token A revocado | 401 |
| 20 | Acceder con token B activo | 200 |
| 21 | Revocar token B | 200 |
| 22 | Acceder con token B revocado | 401 |

**Total de pruebas manuales realizadas: 22.**

Las solicitudes se encuentran almacenadas dentro de la carpeta `Bruno` del repositorio, en la colección `API Academica - Sanctum`.

Para ejecutar nuevamente las pruebas, debe configurarse un entorno local con las variables necesarias, incluyendo la URL base, las credenciales de laboratorio y los tokens generados.

Las pruebas de registros duplicados requieren que previamente se haya ejecutado la solicitud de creación del estudiante.

## 12. Pruebas automatizadas

Se implementó el archivo:

```text
tests/Feature/SanctumAuthenticationTest.php
```

Las pruebas automatizadas comprueban:

- Inicio de sesión correcto.
- Inicio de sesión incorrecto.
- Identidad del usuario autenticado.
- Acceso sin token.
- Token inválido.
- Token válido.
- Token expirado.
- Revocación del token actual.
- Revocación individual de múltiples tokens.

Para ejecutar las pruebas:

```powershell
php artisan test
```

Las pruebas utilizan una base de datos SQLite en memoria para evitar modificar los datos de desarrollo.

## 13. Calidad del código

El formato del código puede comprobarse mediante Laravel Pint:

```powershell
.\vendor\bin\pint.bat --test
```

También se pueden verificar las migraciones, rutas y dependencias mediante:

```powershell
php artisan migrate:status
php artisan route:list --path=api
composer audit
```

## 14. Medidas de seguridad

- Contraseñas almacenadas mediante hashing.
- Tokens personales almacenados mediante hash.
- Protección de rutas mediante middleware.
- Expiración de tokens.
- Revocación individual de credenciales.
- Validación de datos de entrada.
- Limitación de solicitudes al endpoint de inicio de sesión.
- Comunicación HTTPS mediante Caddy.
- Exclusión de archivos sensibles mediante `.gitignore`.
- Respuestas HTTP apropiadas.
- Exclusión de contraseñas en las respuestas JSON.

## 15. Ventajas de Laravel Sanctum

- Integración directa con Laravel.
- Implementación sencilla de tokens personales.
- Revocación individual de tokens.
- Control configurable de expiración.
- Adecuado para aplicaciones móviles y clientes propios.
- No requiere implementar un servidor OAuth 2.0 completo.

## 16. Limitaciones

- Requiere almacenamiento y consulta de tokens.
- No ofrece por sí mismo todos los flujos de autorización de OAuth 2.0.
- La autenticación mediante tokens no sustituye los controles de autorización.
- Un token comprometido puede utilizarse hasta su expiración o revocación.

## 17. Conclusión

Laravel Sanctum constituye una alternativa adecuada para implementar autenticación mediante tokens personales en APIs REST desarrolladas con Laravel.

Durante el proyecto se comprobó la generación, validación, expiración y revocación de tokens, así como la protección de los recursos académicos.

Las pruebas realizadas permitieron comprobar que un usuario puede mantener múltiples tokens activos y revocarlos de manera independiente, proporcionando un control flexible sobre sus credenciales.

La implementación demuestra la importancia de combinar mecanismos de autenticación con validación de datos, almacenamiento seguro de credenciales y comunicación cifrada mediante HTTPS.

## 18. Referencias

- Laravel. (s. f.). Laravel 13.x documentation. https://laravel.com/docs/13.x
- Laravel. (s. f.). Laravel Sanctum. https://laravel.com/docs/13.x/sanctum
- Laravel. (s. f.). HTTP tests. https://laravel.com/docs/13.x/http-tests
- Bruno. (s. f.). Bruno documentation. https://docs.usebruno.com/
- Caddy. (s. f.). Caddy documentation. https://caddyserver.com/docs/