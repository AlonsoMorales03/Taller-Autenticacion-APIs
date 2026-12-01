# Aportes: HTTP Basic Authentication

| # | Criterio | HTTP Basic Authentication |
|---|---|---|
| 1 | ¿Qué identidad verifica? | La de un usuario registrado en `users`, identificado por correo y contraseña. |
| 2 | ¿Cómo se presenta la credencial? | El cliente envía `Authorization: Basic <valor>` en cada solicitud. El valor contiene el correo y la contraseña separados por dos puntos y codificados en Base64. HTTPS protege las credenciales en tránsito. |
| 3 | ¿Dónde se valida? | En el middleware de Laravel, que busca el usuario por correo y verifica la contraseña con `Hash::check` en cada solicitud. |
| 4 | ¿Cómo se controla la expiración? | Basic Auth no define una expiración propia. El servidor valida las credenciales en cada solicitud, según la política de contraseñas de la aplicación. |
| 5 | ¿Cómo se revoca o desactiva? | Cambiar la contraseña invalida la anterior; eliminar al usuario también impide la autenticación. La desactivación por cuenta requiere comprobar el estado del usuario y este proyecto no la implementa. |
| 6 | ¿Requiere almacenamiento de credenciales? | El servidor conserva el correo y el hash de la contraseña, no la contraseña en texto plano. El cliente necesita acceso a la contraseña y debe protegerla. |
| 7 | ¿Qué tipo de consumidor lo utiliza? | Clientes HTTP como Bruno, scripts internos o integraciones sencillas que actúan con una cuenta de usuario. |
| 8 | Ventajas | Es sencillo, tiene amplia compatibilidad y permite reutilizar las cuentas existentes sin administrar tokens de sesión. |
| 9 | Limitaciones | Envía la misma credencial en cada solicitud. Base64 es reversible y se requiere HTTPS. No tiene expiración propia, revocación granular ni cierre de sesión convencional; requiere protección frente a fuerza bruta. |
| 10 | Escenario recomendado | Una API académica o herramienta interna de alcance limitado, con pocos usuarios, HTTPS, controles adicionales y credenciales dedicadas. |

## Preguntas 7, 10 y 11 de la sección 13

Pendientes: no se encontró la consigna original en los recursos disponibles.
