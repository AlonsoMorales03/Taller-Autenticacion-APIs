# Colección Bruno — Passport

La colección usa `https://localhost` para la API y nunca desactiva TLS. Complete
localmente `clientId`, `email` y `password`. Los access tokens y refresh tokens
se leen directamente del almacén OAuth interno de Bruno mediante
`$oauth2`; sus valores no se escriben en los archivos compartidos.

Copie `environments/Local.example.bru` como `environments/Local.bru`. El archivo
`Local.bru` está ignorado por las reglas del repositorio para que sus valores
locales nunca se publiquen.

El redirect URI permanece en `https://passport.localhost/oauth/callback`, tal
como fue registrado. Bruno intercepta ese redirect durante el flujo OAuth.

Para la emisión interactiva, abra **Obtener token - Authorization Code PKCE
S256**, seleccione OAuth 2.0 y pulse **Get Access Token**. El cliente es público,
no tiene secreto y Bruno genera PKCE al estar `pkce: true`; Passport valida el
método `S256`. Después de autorizar, las solicitudes Bearer reutilizan el token
interno correspondiente sin copiarlo ni mostrarlo.

La colección cubre respuestas 200, 201, 401, 403, 404 y 422, scopes correctos e
insuficientes, token inválido, expirado y revocado, renovación y recursos
académicos. El caso expirado referencia el token OAuth de todos los scopes y
requiere esperar al menos 16 minutos desde su emisión. No se incluye ningún
valor de token en Git.
