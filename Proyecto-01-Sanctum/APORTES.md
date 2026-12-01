# Aportes individuales — Proyecto 01: Laravel Sanctum

## Información general

- **Curso:** Tecnologías y Sistemas Web III (ITI-621).
- **Integrante:** 1.
- **Responsable:** Alonso Morales.
- **Mecanismo:** Laravel Sanctum.

## 1. Aporte a la tabla comparativa

| Criterio | Laravel Sanctum |
|---|---|
| ¿Qué identidad verifica? | La identidad de un usuario registrado en el sistema académico mediante un token personal asociado a su cuenta. |
| ¿Cómo se presenta la credencial? | Mediante el encabezado HTTP Authorization utilizando el esquema Bearer Token. |
| ¿Dónde se valida? | En el servidor Laravel, mediante el middleware auth:sanctum y la consulta del token almacenado en la tabla personal_access_tokens. |
| ¿Cómo se controla la expiración? | Mediante la fecha de expiración asociada al token. En el proyecto se configuró una vigencia de una hora. |
| ¿Cómo se revoca o desactiva? | Eliminando el registro del token correspondiente. El endpoint logout revoca exclusivamente el token utilizado en la solicitud. |
| ¿Requiere almacenamiento de credenciales? | Sí. Requiere almacenar los hashes de las contraseñas y los hashes de los tokens personales. |
| ¿Qué tipo de consumidor lo utiliza? | Aplicaciones móviles propias, clientes REST y aplicaciones que consumen servicios desarrollados con Laravel. |
| Ventajas | Integración sencilla con Laravel, revocación individual, control de expiración y facilidad para proteger rutas. |
| Limitaciones | Requiere almacenamiento de tokens y no implementa todos los flujos de autorización delegada de OAuth 2.0. |
| Escenario recomendado | Una aplicación móvil o cliente propio de una institución educativa que necesita consultar información académica mediante una API REST. |

## 2. Pregunta de análisis asignada

### Pregunta 1. ¿Cuál es la diferencia entre autenticación y autorización?

La autenticación y la autorización son procesos complementarios que cumplen funciones diferentes dentro de la seguridad de una API REST.

La autenticación consiste en verificar la identidad del consumidor que intenta acceder al sistema. Su propósito es comprobar que las credenciales presentadas corresponden a un usuario o aplicación reconocida.

Por otra parte, la autorización determina cuáles recursos, funcionalidades u operaciones puede utilizar una identidad después de haber sido autenticada.

En el proyecto desarrollado mediante Laravel Sanctum, la autenticación comienza cuando el usuario envía su correo electrónico y contraseña al endpoint `/api/login`. El sistema verifica las credenciales utilizando el mecanismo de hashing de Laravel y, cuando estas son correctas, genera un token personal de acceso.

Posteriormente, el consumidor presenta ese token mediante el encabezado HTTP Authorization con el esquema Bearer. El middleware `auth:sanctum` verifica su validez antes de permitir el acceso a las rutas académicas.

Durante las pruebas realizadas en Bruno se comprobó que un consumidor con un token válido podía consultar los estudiantes y obtener una respuesta HTTP 200. Por el contrario, cuando el token era inexistente, inválido, expirado o revocado, el servidor devolvía HTTP 401.

La autorización corresponde a una etapa adicional en la que se determina si el consumidor autenticado tiene permiso para realizar una operación específica. Por ejemplo, un usuario podría estar autorizado para consultar estudiantes, pero no necesariamente para registrar nuevos estudiantes.

Laravel Sanctum permite complementar la autenticación mediante habilidades de los tokens, mientras que Laravel también proporciona mecanismos como Gates y Policies para establecer reglas de autorización.

En la implementación realizada, los tokens se generaron con la habilidad general `*`, por lo que no se establecieron restricciones individuales de autorización para las operaciones académicas. La aplicación demuestra principalmente el mecanismo de autenticación y protección de rutas.

Si se implementaran restricciones adicionales y un usuario autenticado intentara realizar una operación para la cual no posee permisos, correspondería devolver HTTP 403 Forbidden.

Por consiguiente, la autenticación responde a la pregunta «¿Quién realiza la solicitud?», mientras que la autorización responde a «¿Qué operaciones tiene permitido realizar?».

Ambos procesos son fundamentales para proteger los recursos de una API REST y evitar accesos indebidos.

## 3. Aporte a la conclusión general

La implementación de Laravel Sanctum permitió comprobar que los tokens personales constituyen una alternativa práctica para proteger APIs REST desarrolladas con Laravel.

Las pruebas realizadas demostraron que un token válido permite acceder a los recursos académicos, mientras que las credenciales ausentes, inválidas, expiradas o revocadas son rechazadas.

Asimismo, se comprobó que un usuario puede disponer de múltiples tokens activos y revocar individualmente cada uno sin afectar los demás.

No obstante, la selección de un mecanismo de autenticación debe considerar el tipo de consumidor, la complejidad de la arquitectura, los requisitos de autorización y el ciclo de vida de las credenciales.

Laravel Sanctum resulta apropiado para aplicaciones propias que requieren una solución sencilla de autenticación mediante tokens, sin necesidad de implementar la infraestructura completa de OAuth 2.0.

## 4. Referencias

- Laravel. (s. f.). Laravel Sanctum. https://laravel.com/docs/13.x/sanctum
- Laravel. (s. f.). Authentication. https://laravel.com/docs/13.x/authentication
- Laravel. (s. f.). Authorization. https://laravel.com/docs/13.x/authorization
- Internet Engineering Task Force. (2022). HTTP Semantics (RFC 9110). https://www.rfc-editor.org/rfc/rfc9110