# Comprobaciones opcionales en Bruno Desktop

Las evidencias gráficas obligatorias ya fueron automatizadas. La CLI de Bruno
no ejecuta el flujo OAuth interactivo incorporado; por ello, estas tres
solicitudes solo necesitan repetirse manualmente si el profesor exige verlas
dentro de Bruno Desktop.

Antes de comenzar, mantenga Caddy y los dos procesos Laravel activos. Abra
**Bruno Desktop**, seleccione la colección **Passport** y el entorno **Local**.
En ese entorno escriba la contraseña local en `password`; no la capture ni la
guarde en archivos compartidos.

## 14 — Emisión OAuth con PKCE

1. Abra `01 - OAuth 2.0 y PKCE/Obtener token - Authorization Code PKCE S256`.
2. En **Auth**, confirme `Authorization Code`, PKCE `S256`, callback
   `https://passport.localhost/oauth/callback` y los cuatro scopes.
3. Pulse **Get Access Token** (o **Authenticate**, según la versión).
4. En el navegador iniciado por Bruno, inicie sesión y pulse **Autorizar**.
5. Regrese a Bruno. Debe indicar que el token fue obtenido; oculte el valor del
   token y no abra cookies ni encabezados.
6. Guarde la captura como `14-bruno-pkce-token-obtenido.png`.

## 15 — Token de alcance limitado

1. Abra `02 - Seguridad y scopes/Obtener token PKCE solo estudiantes read`.
2. Pulse **Get Access Token**, complete el login y autorice.
3. Al regresar, pulse **Send** en esa misma solicitud. Debe aparecer HTTP
   **200** al listar estudiantes.
4. Abra `02 - Seguridad y scopes/Scope insuficiente para materias - 403` y
   pulse **Send**.
   Debe aparecer HTTP **403**.
5. Capture ambas respuestas sin encabezados ni valores de tokens y guarde como
   `15-bruno-scopes-200-403.png`.

## 16 — Expiración real

1. Obtenga nuevamente el token de
   `01 - OAuth 2.0 y PKCE/Obtener token - Authorization Code PKCE S256`.
2. Espere al menos **16 minutos** (la vigencia configurada es 15 minutos).
3. Abra `02 - Seguridad y scopes/Token expirado - 401` y pulse **Send**.
4. Debe aparecer HTTP **401**. No muestre el encabezado `Authorization`.
5. Guarde la captura como `16-bruno-token-expirado-401.png`.

La expiración real ya está cubierta por PHPUnit; esta espera solo aporta una
captura específica de la interfaz de Bruno.
