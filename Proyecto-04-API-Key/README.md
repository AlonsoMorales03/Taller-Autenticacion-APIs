# Proyecto 04: API Key

Esta carpeta corresponde al integrante 4. Las rutas académicas usan `X-API-Key`; la clave identifica a una aplicación, no necesariamente a una persona. No hay roles ni scopes.

## Preparación

Se requiere PHP 8.4.1 o superior para las versiones de Symfony fijadas en `composer.lock`, Composer y SQLite. En este equipo se instaló PHP 8.5 de php.new. Abre otra terminal o ejecuta `source ~/.bashrc`.

```bash
cd Proyecto-04-API-Key
composer install
cp .env.example .env
php artisan key:generate
# Configurar DEMO_USER_PASSWORD en .env con una contraseña ficticia.
touch database/database.sqlite
php artisan migrate --seed
```

No publicar `.env`, la base de datos ni las claves. Los comandos crean claves de 256 bits y las muestran una sola vez; guardarlas en un gestor de secretos.

```bash
php artisan api-client:create 'Sistema de Biblioteca'
php artisan api-client:create 'Aplicación de Matrículas' --expires-at='2030-01-01T00:00:00-06:00'
php artisan api-client:deactivate 1
```

La desactivación afecta solo al ID indicado. Para rotar una clave, crear un cliente nuevo, actualizar el consumidor y desactivar el anterior. La base guarda únicamente SHA-256 de la clave aleatoria, estado, expiración y último uso. El middleware devuelve 401 para claves ausentes, inválidas, vencidas o inactivas. No se incluyen límites de solicitudes ni permisos individuales.

## Rutas

| Método y ruta | Acceso | Estado esperado |
|---|---|---|
| GET /api/status | Público | 200 |
| GET /api/me | API Key | 200: id y nombre de aplicación |
| GET /api/estudiantes | API Key | 200 |
| GET /api/estudiantes/{id} | API Key | 200 o 404 |
| POST /api/estudiantes | API Key | 201 o 422 |
| GET /api/materias | API Key | 200 |
| GET /api/matriculas | API Key | 200 |

Todas las rutas protegidas devuelven 401 si no se presenta una clave válida. No corresponde probar 403 por scopes, pues no existen en esta implementación.

## Bruno, HTTPS y evidencias

La colección está en `../Bruno/04-API-Key` y el JSON compatible con Postman en `../Postman/04-API-Key.postman_collection.json`. Abrir la carpeta en Bruno, seleccionar el entorno Local y usar una variable secreta local para la clave; no guardarla en archivos compartidos. La URL prevista es `https://localhost:8444`, que requiere configurar un proxy HTTPS local y confiar en su CA. No desactivar la validación TLS. Las pruebas de duplicados requieren ejecutar primero Registrar; cambiar `testSuffix` para cada ejecución. Las variables `apiKey`, `apiKeySegundo`, `apiKeyExpirada` y `apiKeyDesactivada` identifican las credenciales de prueba correspondientes. Crear cuatro clientes separados con el comando administrativo, registrar sus claves en un entorno local ignorado, desactivar uno por su ID y esperar a que otro alcance la fecha de expiración configurada. El entorno compartido `Ejemplo` solo contiene valores vacíos. No copiar las claves a ese archivo ni al JSON de Postman. Para las pruebas de expiración y desactivación usar una clave específica y después restaurar una activa. El archivo `Caddyfile` configura el proxy local. En dos terminales, ejecuta `php artisan serve --host=127.0.0.1 --port=8004` y `~/.local/bin/caddy run --config Caddyfile`. Se verificó `/api/status` con curl y la CA de Caddy sin omitir la validación; Caddy no pudo instalarla en el almacén del sistema automáticamente. La CLI de Bruno verificó 16 solicitudes y 16 pruebas usando `--cacert` sin desactivar TLS; el reporte JUnit está en `../Comparacion/Evidencias/04-API-Key/resultados-bruno.junit.xml`. Se agregó la CA de Caddy al almacén NSS del usuario y se configuró `NODE_EXTRA_CA_CERTS` para Bruno Flatpak. Desde el ejecutable de Bruno dentro del contenedor Flatpak se comprobó HTTPS con certificado validado y respuesta 200. Hay que reiniciar Bruno para recoger la configuración; no se pudo controlar visualmente su interfaz gráfica en esta sesión. En esta computadora el entorno ignorado `Local` ya contiene cuatro clientes de demostración: dos activos, uno expirado y otro desactivado. Las 16 solicitudes pasaron con ese entorno. Para abrir Bruno, ejecutar `flatpak run com.usebruno.Bruno`. El informe HTML utiliza bibliotecas cargadas desde CDN, por lo que necesita conexión para visualizarse.

En `Comparacion/Evidencias/04-API-Key/` se guardaron capturas individuales y los informes HTML y JUnit de la ejecución. Estas capturas muestran resultados del informe de Bruno, no de su interfaz gráfica; están disponibles para revisar: status público; /me con dos aplicaciones; lista, consulta y registro de estudiantes; 404; 422 por correo, identificación y campos obligatorios; materias y matrículas; 401 sin clave, incorrecta, expirada y desactivada. Mostrar método, endpoint, estado y respuesta sin mostrar secretos. Añadir evidencia de pruebas automatizadas y desactivación.

## Verificaciones realizadas

Migraciones y seeders completados; `php artisan migrate:status`, `php artisan route:list --path=api`, `php artisan test --compact` (7 pruebas, 42 aserciones), Pint y `composer audit` sin avisos conocidos. Bruno CLI y Newman verificaron cada uno 16 solicitudes y 16 comprobaciones por HTTPS con la CA de Caddy. La plantilla disponible contiene dos pruebas anteriores, no las diez mencionadas en el contexto suministrado.

## Aporte comparativo

| Criterio | API Key |
|---|---|
| Identidad | Aplicación consumidora |
| Presentación | Encabezado `X-API-Key` |
| Validación | Middleware consulta hash, estado y expiración |
| Expiración | Fecha opcional comprobada en cada solicitud |
| Revocación | Desactivación administrativa por ID |
| Almacenamiento | Hash, estado y metadatos en base de datos |
| Consumidor | Sistemas y aplicaciones integradas |
| Ventajas | Sencilla, identifica clientes, desactivación individual |
| Limitaciones | Secreto reutilizable, no identifica necesariamente una persona, sin scopes |
| Escenario | Integración entre sistemas con HTTPS y gestión segura de secretos |

## Respuestas propuestas para el análisis del integrante 4

La distribución recibida asigna al integrante 4 las preguntas 2, 9 y 12, pero sus enunciados oficiales no fueron proporcionados. Las siguientes preguntas son **propuestas por tema**, no una transcripción ni una identificación de las preguntas del profesor. Se pueden adaptar cuando se conozcan los enunciados reales.

### Propuesta para la pregunta 2: ¿Por qué se utiliza autenticación en una API REST?

La autenticación permite verificar la identidad del consumidor antes de entregar recursos protegidos. En esta práctica, cada aplicación recibe una API Key propia y la envía en `X-API-Key`. El middleware calcula su hash, localiza al cliente y comprueba que esté activo y que la clave no haya vencido. Si la comprobación falla, devuelve HTTP 401; si pasa, permite que la solicitud continúe. La autenticación identifica a la aplicación y no establece automáticamente qué operaciones debe poder realizar: esa restricción adicional corresponde a la autorización. La ruta `/api/status` permanece pública para comprobar que el servicio funciona.

### Propuesta para la pregunta 9: ¿Qué diferencias existen entre una API Key y un token de usuario?

Una API Key suele identificar a una aplicación o integración. Por ejemplo, la clave de un sistema de biblioteca permite reconocer a ese sistema, pero no demuestra cuál de sus empleados hizo la solicitud. En cambio, un token de usuario normalmente se emite tras autenticar a una persona y se asocia a su cuenta; puede incluir o relacionarse con permisos, vencimiento y revocación, según el mecanismo usado. Ambas son credenciales que deben protegerse. La API Key de este proyecto tiene vencimiento y desactivación individual, pero no tiene permisos por operación ni identifica usuarios finales. Si se necesitan permisos específicos o acciones atribuibles a una persona, hay que añadir un mecanismo de autorización y, cuando corresponda, autenticación de usuarios.

### Propuesta para la pregunta 12: ¿Cómo se protege una API Key durante su ciclo de vida?

Se genera con `random_bytes`, se entrega una sola vez al registrar el cliente y se almacena únicamente su hash SHA-256. Como la clave tiene 256 bits aleatorios, el hash sirve para verificarla sin guardar el secreto original. El consumidor la envía por HTTPS y debe mantenerla fuera del código, el repositorio, las capturas y los registros. Una fecha de expiración limita su vigencia; si se filtra o ya no se necesita, se desactiva el cliente mediante su ID y, si hace falta, se emite otra clave. La fecha del último uso ayuda a revisar actividad básica. Para un sistema real también convendría limitar intentos y solicitudes, restringir permisos, establecer alertas y aplicar una política de rotación.

La consolidación de la comparación corresponde al integrante 1. Los nombres oficiales de entrega no están en la presentación recibida.

Referencias: [Laravel 13](https://laravel.com/docs/13.x), [PHP random_bytes](https://www.php.net/manual/en/function.random-bytes.php), [Caddy HTTPS](https://caddyserver.com/docs/automatic-https), [Bruno](https://www.usebruno.com/downloads).

## Estado de integración

La rama `feature/p4-apikey` parte de `da9ce39`. El `main` remoto contiene cambios de Sanctum y no modifica el proyecto 04; se revisó sin fusionar cambios ni modificar ramas de compañeros. En la revisión inicial no se había realizado commit, push ni pull request. Las preguntas 2, 9 y 12 se asignan al integrante 4 según el texto de distribución, pero sus enunciados no fueron suministrados.

## Comprobación final local

Se volvió a ejecutar la colección Local: 16 solicitudes y pruebas aprobadas por HTTPS. Laravel: 7 pruebas y 42 aserciones aprobadas; Pint y `composer audit` sin avisos. La colección utiliza un sufijo único para evitar duplicados entre ejecuciones. Las respuestas propuestas del integrante 4 fueron aceptadas por el estudiante; los enunciados originales siguen sin estar disponibles. La ventana gráfica de Bruno no estuvo accesible para su control durante la comprobación. Si Bruno estaba abierto antes de configurar el certificado, cerrarlo y volver a abrirlo para que reciba la variable de entorno.

## Informe de preparación para integración — 30 de noviembre de 2026

La revisión se realizó sin modificar ramas de compañeros, sin incorporar cambios al índice de Git y sin crear commits en ninguna rama ni subir nada. Se actualizó la información de las ramas remotas mediante `git fetch` y se compararon estos puntos:

| Referencia revisada | Revisión | Estado |
|---|---|---|
| Rama local `feature/p4-apikey` | `da9ce39` más cambios locales | Implementación de API Key sin commit |
| `origin/main` | `a358144` | Incluye Sanctum |
| `origin/feature/p1-sanctum` | `50d93bd` | Su contenido ya está incorporado en `origin/main` |
| `origin/feature/p3-passport` | `eb90795` | Trabajo de Passport independiente |
| `origin/feature/p5-basic-auth` | `3a03a10` | Trabajo de Basic Auth independiente |

Se simuló la combinación de los cambios locales propuestos con cada rama y también una combinación conjunta de `main`, Passport, Basic Auth y API Key. Git no detectó conflictos de contenido; las rutas modificadas por API Key no coinciden con las rutas modificadas por las otras ramas respecto de la base común. La simulación no modifica la rama, no reemplaza la revisión de un pull request ni garantiza el resultado si los compañeros suben más cambios después.

Se identificó un conflicto potencial de puertos al ejecutar proyectos simultáneamente: Basic Auth usa HTTPS 8443 y Passport usa el puerto interno 8000. API Key se cambió a HTTPS `localhost:8444` y backend `127.0.0.1:8004`; Caddy escucha solo en `127.0.0.1` y tiene desactivado su puerto administrativo. La colección, el entorno local, la exportación Postman y los comandos de este documento reflejan los nuevos puertos. Las 16 solicitudes de Bruno pasaron tras el cambio; ver `../Comparacion/Evidencias/04-API-Key/integracion-8444.html` y su reporte JUnit. Las capturas previas documentan la ejecución anterior en el puerto 8443.

Las pruebas de Laravel pasaron con 7 pruebas y 42 aserciones; Pint y `composer audit` no reportaron problemas. Se verificó que `.env`, SQLite, `vendor` y `Bruno/04-API-Key/environments/Local.bru` están ignorados; se escanearon los archivos propuestos sin encontrar las claves del entorno local. Es necesario mantener esas exclusiones al preparar el commit.

La entrega propuesta comprende los cambios de `Proyecto-04-API-Key`, la colección `Bruno/04-API-Key`, la colección `Postman/04-API-Key.postman_collection.json` y las evidencias `Comparacion/Evidencias/04-API-Key`. El archivo local `REspuestas ` contiene una copia de las respuestas del README: es un archivo creado por el estudiante y no se ha eliminado; conviene decidir si incluirlo, aunque resulta duplicado. El PDF de clase no fue incluido en la simulación de entrega.

Antes de publicar o integrar cambios, volver a consultar las ramas remotas, repetir la revisión, seleccionar explícitamente los archivos y comprobar que el diff no incluya secretos ni trabajo ajeno.
