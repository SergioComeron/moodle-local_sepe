# local_sepe — conector SOAP SEPE para Moodle

Plugin Moodle (`local_sepe`) que **expone** el servicio SOAP 1.1 `ProveedorCentroTFWS` (Orden TMS/369/2019, Anexo V). El SEPE llama a una URL HTTPS de tu campus. Moodle es la fuente de datos. **No** se llama a ninguna API de sepe.es.

## Aviso (léelo antes de enseñarlo a un lead)

Este software es un **conector técnico**. No acredita el centro, no sustituye el IAE ni el alta o inscripción en el registro de centros, y **no es una homologación del SEPE**. No lo presentes como plataforma validada. Hasta pasar el kit oficial sobre un centro realmente inscrito, es desarrollo.

## Qué hay listo esta noche

| Prioridad | Estado |
| --- | --- |
| **A.** SOAP 1.1 + WS-Security UsernameToken + 6 operaciones con formas `RESPUESTA_*` | Hecho. `php tests/smoke.php` debe pasar. |
| **B.** Plugin Moodle instalable, tablas propias, UI admin para lo que Moodle no tiene | Hecho (copiar a `moodle/local/sepe`). |
| **C.** Lectura real de Moodle donde es trivial | Hecho si la acción tiene `courseid`: matrículas, completion, calificaciones, logs. |

Pendiente (no bloquea una demo técnica): kit oficial SEPE, homologación, agregados de uso más finos (horas reales frente a recuento de logs), contratos CFA, tutores desde fichas Moodle.

## Instalación en Moodle 4.x

1. Copia **todo este repositorio** a `moodle/local/sepe/` (el `version.php` tiene que quedar en esa ruta).
2. Sitio administración → Notificaciones y deja que Moodle instale `local_sepe` (crea `local_sepe_action` y `local_sepe_user`).
3. Administración del sitio → Plugins → Plugins locales → **Conector SEPE de teleformación**:
   - **Contraseña WS-Security**: la que pactéis con el SEPE (PasswordText). Nunca la subas a git.
   - Usuario: `SEPE` (salvo que el kit diga otra cosa).
   - Datos del centro (`ORIGEN_CENTRO` 2 caracteres, `CODIGO_CENTRO` 16, nombre, teléfono, email).
   - `URL_PLATAFORMA`: `https://tu-campus.ejemplo`.
   - `URL_SEGUIMIENTO` y `soap:address`:  
     `https://tu-campus.ejemplo/local/sepe/ws/service.php`
4. Plugins locales → **Acciones formativas SEPE**: alta manual o espera a `crearAccion`.
5. En cada acción, pon el **ID de curso Moodle** para que `obtenerAccion` mezcle alumnos reales.
6. **Documentos de participantes SEPE**: NIF/NIE (Moodle no los trae). Si el `idnumber` del usuario es `12345678Z`, se usa solo.

El endpoint **no pide login Moodle**. El SEPE entra con UsernameToken. En producción: **solo HTTPS**.

WSDL (con `soap:address` reescrito):

`https://tu-campus.ejemplo/local/sepe/ws/service.php?wsdl`

## Mapeo Moodle ↔ XSD

| SEPE | Origen |
| --- | --- |
| Centro | Ajustes del plugin (`crearCentro` / `obtenerDatosCentro` los leen y escriben) |
| Acción formativa | Tabla `local_sepe_action` (payload WSDL + columnas admin) |
| Curso Moodle | Campo `courseid` de la acción (opcional) |
| Participantes | Usuarios matriculados del curso, si hay `courseid` |
| NIF / tipo documento | Tabla `local_sepe_user`, o `user.idnumber` tipo `12345678Z` |
| Resultado / nota | Completion de curso y nota del curso |
| Uso (mañana/tarde/noche) | Recuento de `logstore_standard_log` (aproximado) |
| Tutores, especialidades extra, contratos CFA | Van en el XML de `crearAccion` o se editan en el payload; no están en el núcleo de Moodle |

## Arranque local sin Moodle (demo SOAP)

Sirve para enseñar el contrato esta noche si el campus aún no está a mano. Misma pila SOAP y las mismas tablas SQLite.

```bash
sudo apt-get install php8.3-cli php8.3-xml php8.3-sqlite3 php8.3-mbstring php8.3-curl
cp .env.example .env   # edita SEPE_PASSWORD
./bin/serve
```

- Contexto: `http://127.0.0.1:43123/soap`
- SOAP POST: la misma URL
- WSDL: `http://127.0.0.1:43123/soap?wsdl`

## Prueba de humo

```bash
php tests/smoke.php
```

Arranca un servidor temporal, envía las 6 operaciones con UsernameToken y comprueba que no hay Fault. Contraseña incorrecta o sin token → Fault.

Contra un Moodle ya levantado:

```bash
export SMOKE_BASE_URL=https://tu-campus.ejemplo/local/sepe/ws/service.php
# El script usa la contraseña interna de prueba; adáptala o usa los curl de abajo.
```

## Kit mental — envelopes SOAP

Cabecera común (sustituye la contraseña):

```xml
<soap:Header>
  <wsse:Security xmlns:wsse="http://docs.oasis-open.org/wss/2004/01/oasis-200401-wss-wssecurity-secext-1.0.xsd">
    <wsse:UsernameToken>
      <wsse:Username>SEPE</wsse:Username>
      <wsse:Password Type="http://docs.oasis-open.org/wss/2004/01/oasis-200401-wss-username-token-profile-1.0#PasswordText">CAMBIA-ESTO</wsse:Password>
    </wsse:UsernameToken>
  </wsse:Security>
</soap:Header>
```

`SOAPAction` = nombre de la operación. Cuerpos:

**obtenerDatosCentro**

```xml
<impl:obtenerDatosCentro xmlns:impl="http://impl.ws.application.proveedorcentro.meyss.spee.es"/>
```

**crearCentro** — `DATOS_IDENTIFICATIVOS` (código de centro longitud 16).

**crearAccion** — árbol de `tests/fixtures/accion_formativa.xml` (`CODIGO_ACCION` longitud 30).

**obtenerListaAcciones** — cuerpo vacío del elemento de operación.

**obtenerAccion / eliminarAccion** — `entsal:ID_ACCION` con origen y código.

Ejemplo `curl` contra el servidor local:

```bash
curl -sS -H 'Content-Type: text/xml; charset=utf-8' -H 'SOAPAction: "obtenerDatosCentro"' \
  --data-binary @- http://127.0.0.1:43123/soap <<'EOF'
<?xml version="1.0" encoding="UTF-8"?>
<soap:Envelope xmlns:soap="http://schemas.xmlsoap.org/soap/envelope/">
  <soap:Header>
    <wsse:Security xmlns:wsse="http://docs.oasis-open.org/wss/2004/01/oasis-200401-wss-wssecurity-secext-1.0.xsd">
      <wsse:UsernameToken>
        <wsse:Username>SEPE</wsse:Username>
        <wsse:Password Type="http://docs.oasis-open.org/wss/2004/01/oasis-200401-wss-username-token-profile-1.0#PasswordText">change-me-local-only</wsse:Password>
      </wsse:UsernameToken>
    </wsse:Security>
  </soap:Header>
  <soap:Body>
    <impl:obtenerDatosCentro xmlns:impl="http://impl.ws.application.proveedorcentro.meyss.spee.es"/>
  </soap:Body>
</soap:Envelope>
EOF
```

`CODIGO_RETORNO`: `0` correcto, `1` aviso (centro con acciones / acción existente), `2` parámetro o no encontrada, `-1` error interno.

## Stack

PHP 8.x y DOM nativo (fidelidad al WSDL: namespaces `impl` / `entsal` / `salida`, locales unqualified). En Moodle, `$DB` y `get_config`. Sin Moodle, SQLite en `data/` para la demo. No se usa NuSOAP.

## Estructura

```
version.php settings.php lib.php     Plugin Moodle
db/ install.xml access.php
lang/es|en/local_sepe.php
classes/                             Repos Moodle, enricher, formularios, privacidad
ws/service.php                       Endpoint SOAP (Moodle o demo)
wsdl/ProveedorCentroTFWS.wsdl
actions.php action_edit.php users.php UI admin
src/                                 Motor SOAP compartido
bin/serve public/ tests/             Demo local + humos
```
