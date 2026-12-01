# Aportes: HTTP Basic Authentication

1. **Identidad:** verifica el correo y la contraseña de un usuario existente.
2. **Presentación:** `Authorization: Basic` seguido de las credenciales codificadas en Base64.
3. **Validación:** el middleware de la API busca el usuario y compara el hash con `Hash::check` en cada solicitud.
4. **Expiración:** Basic no define vencimiento propio; depende de la política de contraseñas de la aplicación.
5. **Revocación:** cambiar la contraseña o desactivar/eliminar al usuario impide futuras autenticaciones; este proyecto no implementa desactivación.
6. **Almacenamiento:** la base guarda hashes, no contraseñas en texto plano. El cliente debe proteger su copia de la contraseña.
7. **Consumidor:** clientes HTTP capaces de enviar credenciales en cada solicitud, por ejemplo herramientas de pruebas o integraciones sencillas.
8. **Ventajas:** simplicidad, interoperabilidad y ausencia de infraestructura de tokens.
9. **Limitaciones:** credenciales reutilizadas en cada petición, sin revocación granular ni vencimiento propios; requiere TLS y protección frente a fuerza bruta.
10. **Escenario recomendado:** laboratorio o integración sencilla bajo HTTPS con controles adicionales y credenciales dedicadas.

## Preguntas 7, 10 y 11 de la sección 13

Pendientes: no se encontró la consigna original en los recursos disponibles.
