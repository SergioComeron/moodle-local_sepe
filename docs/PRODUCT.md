# Producto — local_sepe

`local_sepe` es un conector SOAP 1.1 del servicio `ProveedorCentroTFWS` descrito en la Orden TMS/369/2019, Anexo V. El SEPE llama a una URL HTTPS del campus. Moodle es la fuente de datos. El plugin no llama a ninguna API de sepe.es.

## Principios

- El contrato público es el WSDL y el XSD oficiales. Las seis operaciones son `obtenerDatosCentro`, `crearCentro`, `crearAccion`, `obtenerListaAcciones`, `obtenerAccion` y `eliminarAccion`.
- Moodle aporta centro, acciones, matrículas, finalización, notas y logs. Lo que Moodle no guarda (documento del alumno, tutores, contratos CFA) sale del payload SEPE o de las tablas del plugin, y el README dice qué campo no se rellena.
- El software es público bajo GNU GPL v3 o posterior, tal cual, sin garantía.
- No se promete acreditación oficial, alta en el IAE, homologación ni un precio. Superar el kit `ProvCentTFVal` en un entorno de prueba (0 KO) es una autoevaluación técnica del servicio web. La acreditación sigue siendo del centro.
- La contraseña WS-Security la acuerda el centro. No va en el repositorio.

## Publicación en el directorio de plugins de Moodle

Antes de pedir la publicación, y solo con el OK de Sergio:

- `version.php` declara `$plugin->requires = 2024100700` y `$plugin->supported = [405, 503]` (Moodle 4.5–5.3).
- Hay API de privacidad para `local_sepe_user`.
- La CI de la matriz está verde y `php tests/smoke.php` pasa.
- El paquete no incluye `.env`, contraseñas, claves ni certificados.
- La ficha no dice que el plugin sea oficial del SEPE ni que acredite al centro.
- `wsdl/ProveedorCentroTFWS.wsdl` sigue siendo el fichero oficial, sin reescritura local del contrato.
