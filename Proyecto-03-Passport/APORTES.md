# Aportes del Proyecto 03 — Laravel Passport

## Diez criterios de comparación

| Criterio | Passport en esta implementación |
|---|---|
| ¿Qué identidad verifica? | Verifica a una persona usuaria de Laravel durante el login y vincula el access token con su `user_id`. También identifica al cliente público **Sistema de Biblioteca** mediante `client_id`. |
| ¿Cómo se presenta la credencial? | La API recibe `Authorization: Bearer <access_token>`. El authorization code y el refresh token solo se presentan ante `/oauth/token` durante sus intercambios correspondientes. |
| ¿Dónde se valida? | El guard `api` con driver `passport` valida firma, vigencia y revocación. `CheckToken` valida los scopes sobre las rutas académicas. Passport usa las claves RSA locales y sus tablas `oauth_*`. |
| ¿Cómo se controla la expiración? | Passport incorpora la expiración al token firmado. El access token dura 15 minutos y el refresh token 30 días, configurados en `AppServiceProvider`. Un token vencido recibe 401. |
| ¿Cómo se revoca o desactiva? | `POST /api/logout` revoca el access token actual y su refresh token asociado dentro de una transacción. Un intento posterior con el access token recibe 401. |
| ¿Requiere almacenamiento de credenciales? | Sí. Passport conserva clientes, authorization codes, identificadores de access tokens y refresh tokens, scopes y estado de revocación en las tablas `oauth_*`. Las contraseñas de usuarios permanecen hasheadas. |
| ¿Qué tipo de consumidor lo utiliza? | Aplicaciones externas que actúan en nombre de una persona y necesitan permisos delegados. Aquí se modela un cliente público que no puede custodiar un client secret. |
| Ventajas | Protocolo estándar, consentimiento explícito, permisos granulares, separación entre usuario y cliente, tokens de corta duración, renovación controlada y revocación centralizada. PKCE protege el canje del authorization code. |
| Limitaciones | Requiere más componentes y persistencia que API Key; necesita gestionar claves RSA, clientes, redirect URIs, consentimiento, tokens y HTTPS. Una configuración incorrecta de redirects o scopes amplía el riesgo. |
| Escenario recomendado | Integraciones donde una aplicación externa necesita acceso limitado y revocable a recursos de una persona, como el Sistema de Biblioteca consultando estudiantes autorizados. |

## Pregunta 5: ¿Qué aporta OAuth 2.0 que no ofrece una autenticación sencilla mediante API Key?

OAuth 2.0 aporta **delegación de autorización**. Una API Key normalmente identifica a una aplicación y suele conceder un conjunto fijo de permisos; por sí sola no demuestra qué persona autorizó el acceso ni ofrece un proceso estándar de consentimiento. En nuestra implementación, Passport autentica primero al propietario del recurso, muestra que `Sistema de Biblioteca` solicita permisos concretos y emite un token vinculado tanto al usuario como al cliente.

Además, el protocolo define un ciclo de vida: authorization code de un solo uso, access token de 15 minutos, refresh token de 30 días y revocación. Los scopes permiten reducir el privilegio. Por ejemplo, un token con `estudiantes:read` puede listar estudiantes, pero recibe 403 al intentar consultar materias. Con una API Key sencilla, esta separación por usuario, cliente, consentimiento y permisos tendría que diseñarse de forma propietaria.

PKCE S256 añade protección específica para clientes públicos: aunque alguien intercepte el authorization code, no puede canjearlo sin el `code_verifier`. La API Key, en cambio, es una credencial estática que concede acceso a quien la posea hasta que sea rotada o desactivada.

## Pregunta 6: ¿Qué función cumplen los scopes en OAuth 2.0?

Los scopes representan los permisos que el cliente solicita y que la persona autoriza. Limitan lo que un access token puede hacer y aplican el principio de mínimo privilegio. No sustituyen la autenticación: primero Passport valida que el token sea auténtico, vigente y no revocado; después `CheckToken` decide si contiene el permiso requerido.

La implementación define:

- `estudiantes:read`: listar y consultar estudiantes.
- `estudiantes:write`: registrar estudiantes.
- `materias:read`: listar materias.
- `matriculas:read`: listar matrículas.

Esta separación produce una diferencia comprobable entre 401 y 403. Sin token válido se devuelve 401. Con un token válido pero sin `materias:read`, `GET /api/materias` devuelve 403. Con el scope correcto devuelve 200. Así, el mismo servidor puede emitir tokens distintos para necesidades distintas sin otorgar acceso total a cada cliente.
