# Diseño — local_sepe

## Motor y adaptador

`src/` es el motor SOAP: parser, UsernameToken, handlers y constructores de respuesta. No depende de Moodle. Sin campus, persiste en SQLite (`public/`, `bin/serve`).

El plugin Moodle es el adaptador. `classes/factory.php` monta el mismo motor con repositorios que leen `$DB` y `get_config`. `ws/service.php` elige Moodle si encuentra `config.php` tres niveles arriba; si no, arranca el motor suelto.

Los repositorios implementan `AccionRepositoryInterface` y `CenterRepositoryInterface`. El handler no sabe si detrás hay SQLite o Moodle. `list_ids()` es el nombre compartido de ese contrato PHP. La operación SOAP sigue llamándose `obtenerListaAcciones`.

## Fidelidad al contrato

- Namespaces `impl`, `entsal` y `salida`, SOAP 1.1, locales unqualified, como el WSDL.
- `wsdl/ProveedorCentroTFWS.wsdl` no se edita. En tiempo de ejecución solo se reescribe `soap:address` para apuntar al campus.
- `CODIGO_RETORNO`: `0` correcto, `1` aviso, `2` parámetro o no encontrada, `-1` error interno.
- El listón de aceptación del servicio es el kit oficial `ProvCentTFVal` con 0 KO. `tests/smoke.php` comprueba las seis operaciones y los Fault de autenticación; no sustituye al kit.

## Compatibilidad

Moodle 4.5–5.3. El PHP mínimo lo marca la rama: 8.1 en 4.5, 8.2 en 5.0 y 5.1, 8.3 en 5.2 y 5.3. La CI prueba el PHP más bajo y el más alto de cada rama, con PostgreSQL y MariaDB.

El enricher de curso solo mezcla matrículas cuando la acción tiene `courseid`. El reparto de horas por franja usa `strftime` y solo aplica en SQLite; en MySQL y PostgreSQL se informa el recuento de eventos, no las horas oficiales del expediente.
