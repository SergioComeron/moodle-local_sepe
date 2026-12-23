# Seguridad — local_sepe

Modelo ligero. Importa lo que el SEPE y el campus intercambian de verdad.

## Qué proteger

- **Credenciales WS-Security.** Usuario y contraseña PasswordText viven en la configuración del plugin (`sepeusername`, `sepepassword`) o, en el arranque suelto, en `.env`. No se versionan. La comparación usa `hash_equals`. En producción el endpoint va solo por HTTPS: PasswordText viaja en claro dentro del XML.
- **Datos personales en el XML.** `obtenerAccion` puede devolver documento, nombre y resultados de alumnos, y tutores si venían en el payload. Esas respuestas solo salen tras un UsernameToken válido. La API de privacidad cubre `local_sepe_user`.
- **Acceso directo por URL.** Los ficheros PHP del plugin que no son el endpoint llevan `defined('MOODLE_INTERNAL') || die()`. El endpoint `ws/service.php` no puede hacer ese `die()` al inicio: también es la entrada del motor suelto, y carga `config.php` solo cuando Moodle está presente.
- **XML.** `RequestParser` carga el cuerpo con `LIBXML_NONET` y rechaza un envelope que no sea SOAP 1.1 o una operación fuera de la lista. No se debe activar la resolución de entidades externas ni quitar `LIBXML_NONET`.

## Qué no bloquear de más

- El WSDL servido en `?wsdl` es público a propósito: el SEPE y el kit lo descargan. No lleva la contraseña.
- La documentación, el README y `docs/` no son secretos.
- La prueba de humo usa la contraseña de laboratorio `smoke-local-password`. No se lanza contra producción.
- No hace falta exigir login de Moodle en el endpoint: el SEPE no tiene sesión Moodle. La autenticación es el UsernameToken.
