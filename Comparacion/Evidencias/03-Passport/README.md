# Evidencias — Proyecto 03 Passport

Esta carpeta contiene resultados reales y sanitizados de la implementación.
Los reportes automáticos omiten encabezados y cuerpos que puedan contener
tokens. No se almacenan contraseñas, refresh tokens ni claves privadas.

## Evidencias automáticas

- `bruno-resultados.json`: ejecución HTTPS de la colección Bruno con tokens
  emitidos mediante Authorization Code + PKCE S256.
- `verificacion-final.txt`: migraciones, rutas, PHPUnit, Pint, Composer y Git.
- `oauth-https.txt`: comprobación del flujo real de emisión, `/api/me`, refresh
  y revocación sobre HTTPS con validación TLS.
- `01-https-estado-200.png`: HTTPS confiable y respuesta pública 200.
- `02-oauth-consentimiento-scopes.png`: consentimiento del cliente y scopes.
- `03-oauth-token-emitido.png`: código PKCE intercambiado y token almacenado.
- `04-api-me-200.png`: identidad autenticada, sin mostrar el token.
- `05-refresh-token-200.png`: renovación correcta.
- `06-revocacion-token-200.png`: revocación del access token y refresh token.
- `09-bruno-registrar-estudiante-201.png`: creación académica 201.
- `10-bruno-estudiante-inexistente-404.png`: recurso inexistente 404.
- `11-bruno-validacion-422.png`: validación académica 422.
- `12-bruno-scope-insuficiente-403.png`: autorización insuficiente 403.
- `13-bruno-token-revocado-401.png`: rechazo posterior a revocación 401.

Las capturas `07` y `08` son reportes consolidados complementarios. Todas las
capturas anteriores son resultados reales y fueron generadas sin mostrar
contraseñas, cookies, encabezados de autorización ni valores de tokens.

## Comprobaciones opcionales en Bruno Desktop

La evidencia obligatoria quedó automatizada. Si se exige además demostrar las
tres solicitudes que dependen de la interfaz OAuth de Bruno Desktop, consulte
`CAPTURAS-PENDIENTES.md` para los pasos exactos.

La procedencia, instalación y retirada de la CA están en `CA-LOCAL.md`.
