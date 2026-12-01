# CA local de Caddy

La CA instalada corresponde al archivo local generado por Caddy para este
proyecto. Antes de instalarla se comprobó lo siguiente:

- Sujeto y emisor: `CN=Caddy Local Authority - 2026 ECC Root`.
- Extensión de autoridad certificadora: activa.
- Huella SHA-1: `EF17320B60AAFA58ED6B4F2C22A8218E72FE1301`.
- El certificado público no contiene clave privada.
- Instalación: únicamente `CurrentUser\Root` del usuario `andrew\andrew mena`.
- Coincidencias en `LocalMachine\Root`: cero.

HTTPS fue validado en Microsoft Edge contra `https://localhost/api/status`, sin
opciones para ignorar errores TLS. La evidencia se encuentra en
`01-https-estado-200.png`.

## Retirada al terminar la actividad

Ejecutar en PowerShell como el mismo usuario que instaló la CA:

```powershell
certutil -user -delstore Root "EF17320B60AAFA58ED6B4F2C22A8218E72FE1301"
```

Después, confirmar que no queden coincidencias:

```powershell
Get-ChildItem Cert:\CurrentUser\Root |
    Where-Object Thumbprint -eq 'EF17320B60AAFA58ED6B4F2C22A8218E72FE1301'
```

La segunda orden no debe producir resultados. No se debe borrar ni importar
ningún otro certificado.
