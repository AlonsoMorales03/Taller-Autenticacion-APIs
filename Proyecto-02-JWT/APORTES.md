# Aportes del integrante 2 — JWT

## Tabla comparativa: JWT

| Criterio | JWT |
|---|---|
| Identidad | Usuario registrado, identificado por el claim `sub`. |
| Presentación | Encabezado `Authorization: Bearer <token>`. |
| Validación | Middleware JwtAuthentication y guard api; biblioteca JWT Auth verifica firma HS256, claims, expiración y lista de revocación; el guard recupera el usuario. |
| Expiración | Claim `exp`, TTL de 60 minutos por configuración propuesta. |
| Revocación | Logout invalida el JWT actual mediante blacklist; refresh rota el token y revoca el anterior. |
| Almacenamiento | No requiere guardar todos los JWT emitidos; almacena usuarios, secreto local y entradas de revocación en caché persistente de SQLite. |
| Consumidor | Aplicaciones móviles y clientes de APIs autenticados como usuarios. |
| Ventajas | Token firmado, expiración configurable y transporte estándar Bearer. |
| Limitaciones | Payload legible, riesgo de robo de token, necesidad de proteger la clave y mantener estado para revocación inmediata. |
| Escenario recomendado | API de aplicación móvil o arquitectura distribuida que requiere tokens firmados; en esta implementación hay dependencias de usuarios y caché. |

## Preguntas de análisis

### 3. ¿Qué diferencia existe entre un token personal de Sanctum y un JWT?
Sanctum emite un token personal opaco y almacena su hash en la base de datos; valida el token mediante una consulta. JWT contiene claims como sub, iat y exp y una firma que permite comprobar su integridad. En nuestra API, el guard JWT también consulta al usuario y la blacklist, por lo que no se elimina toda dependencia de almacenamiento. Por ejemplo, /api/me usa el sub para identificar al usuario.

### 4. ¿Por qué JWT no garantiza por sí solo que un token pueda revocarse inmediatamente?
La firma y la fecha de expiración no cambian si el usuario cierra sesión. Sin un control adicional, un token previamente emitido sigue siendo aceptable hasta que expire. Nuestra solución configura una blacklist persistente y el endpoint /api/logout invalida el token actual. La prueba prevista consiste en reutilizarlo y comprobar HTTP 401.

### 8. ¿Cuál mecanismo seleccionaría para una aplicación móvil que consume una API propia? Justifique.
Seleccionaría Sanctum cuando se trata de una aplicación propia con backend Laravel, por su simplicidad y revocación directa de tokens personales. JWT es una alternativa cuando se requiere validar tokens firmados en distintos servicios o gestionar claims y expiración explícitos. En ambos casos, la aplicación debe usar HTTPS y guardar credenciales de forma segura. En JWT, el cliente envía el token Bearer al consultar /api/me y los recursos académicos.

> Las conclusiones describen el diseño implementado; confirmar y ajustar con los resultados reales de las pruebas antes de entregar.
