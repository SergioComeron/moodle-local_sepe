# local_sepe — conector SOAP SEPE para Moodle

Plugin Moodle (`local_sepe`) que **expone** el servicio SOAP 1.1 `ProveedorCentroTFWS` (Orden TMS/369/2019, Anexo V). El SEPE llama a una URL HTTPS del campus. Moodle es la fuente de datos. El plugin **no** llama a ninguna API de sepe.es.

- Información: <https://sergiocomeron.com/sepe/>
- Documentación: <https://sergiocomeron.com/sepe/docs/>

## Aviso importante

**No es un plugin oficial del SEPE** y **no acredita ni inscribe el centro**. No sustituye el IAE, el alta en el registro de centros ni la homologación administrativa.

Implementa el contrato técnico de la Orden TMS/369/2019 (servicio `ProveedorCentroTFWS`, SOAP 1.1 con WS-Security UsernameToken) y **supera el kit oficial `ProvCentTFVal` en entornos de prueba (0 KO)**. Ese resultado es la autoevaluación técnica del servicio web. La acreditación, la inscripción y el cumplimiento normativo **siguen siendo responsabilidad del centro**. Instalar el plugin no acredita al centro ni a su oferta formativa.

Los datos que el SEPE recibe salen de Moodle con estos límites:

- **Horas de uso (mañana, tarde y noche).** Si la acción tiene un curso Moodle (`courseid`) y el bloque `USO` de la especialidad está vacío, el plugin cuenta filas de `logstore_standard_log` (origen `web`) y las reparte por franja horaria. `NUMERO_ACCESOS` y `DURACION_TOTAL` son ese número de eventos, no horas de reloj ni la duración de sesión de Moodle. El reparto horario usa SQL de SQLite (`strftime`). En MySQL o PostgreSQL esa consulta no se aplica y solo se rellena `SEGUIMIENTO_EVALUACION` con el recuento de eventos y de usuarios. No son las horas oficiales de teleformación del expediente. Si `crearAccion` ya trae `USO`, el plugin no lo sustituye.
- **Tutores.** No se leen de los roles ni de las fichas de usuario de Moodle. `TUTORES_FORMADORES` permanece como llegó en `crearAccion` o como se editó en el payload de la acción. Cuando los participantes se construyen desde las matrículas, `TUTORIAS_PRESENCIALES` va vacío.
- **Contratos de formación (CFA).** Moodle no almacena el contrato. Al construir participantes desde el curso, `CONTRATO_FORMACION` queda vacío. Si la acción tiene `courseid` y hay alumnos con documento, el nodo `PARTICIPANTES` se sustituye entero: un contrato que solo estuviera en el XML previo no se conserva.

**Licencia.** Software libre bajo la [GNU GPL v3](LICENSE) (o posterior), **tal cual, sin garantía de ningún tipo y sin soporte gratuito garantizado**.

### Important notice

This is **not an official SEPE plugin** and it **does not accredit or register the centre**. It implements the technical contract of Orden TMS/369/2019 (`ProveedorCentroTFWS`) and passes the official `ProvCentTFVal` kit in test setups (0 KO). Centre accreditation, registration and regulatory compliance remain the centre's responsibility. Usage hours are event counts from the Moodle log store, not clock hours. Tutors and CFA (training) contracts are not read from Moodle core; see the Spanish notice above for how each field is sourced. Provided under GPL v3 **as is**, with no warranty and no guaranteed free support.

Docs: <https://sergiocomeron.com/sepe/docs/> · Info: <https://sergiocomeron.com/sepe/>

## Instalación en Moodle 4.5–5.3

El plugin declara soporte desde Moodle 4.5 hasta 5.3 (`$plugin->requires = 2024100700`, `$plugin->supported = [405, 503]`). Supported releases are Moodle 4.5 through 5.3.

1. Copia **todo este repositorio** a `moodle/local/sepe/` (el `version.php` tiene que quedar en esa ruta).
2. Administración del sitio → Notificaciones, y deja que Moodle instale `local_sepe` (crea `local_sepe_action` y `local_sepe_user`).
3. Administración del sitio → Plugins → Plugins locales → **Conector SEPE de teleformación**:
   - **Contraseña WS-Security**: la que el centro acuerde para el UsernameToken (PasswordText). No la subas a git.
   - Usuario: `SEPE` (salvo que el kit indique otra cosa).
   - Datos del centro (`ORIGEN_CENTRO` de 2 caracteres, `CODIGO_CENTRO` de 16, nombre, teléfono, email).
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
| Acción formativa | Tabla `local_sepe_action` (payload del WSDL + columnas de administración) |
| Curso Moodle | Campo `courseid` de la acción (opcional) |
| Participantes | Usuarios matriculados del curso, si hay `courseid` y documento |
| NIF / tipo documento | Tabla `local_sepe_user`, o `user.idnumber` con forma `12345678Z` |
| Resultado / nota | Finalización del curso y nota final del ítem de curso |
| Uso (mañana/tarde/noche) | Recuento de `logstore_standard_log` si `USO` viene vacío. No son horas de reloj |
| Tutores | XML de `crearAccion` o payload editado. No salen de los roles de Moodle |
| Contratos CFA | No salen de Moodle. Al mezclar matrículas, `CONTRATO_FORMACION` queda vacío |

## Arranque local sin Moodle

Misma pila SOAP y las mismas formas de respuesta, con SQLite en `data/` (ese directorio no se versiona). Sirve para probar el contrato sin un campus.

```bash
sudo apt-get install php8.3-cli php8.3-xml php8.3-sqlite3 php8.3-mbstring php8.3-curl
cp .env.example .env   # edita SEPE_PASSWORD; no subas .env
./bin/serve
```

- Contexto: `http://127.0.0.1:43123/soap`
- SOAP POST: la misma URL
- WSDL: `http://127.0.0.1:43123/soap?wsdl`

La contraseña de `.env.example` (`change-me-local-only`) es un marcador de posición. Cámbiala en `.env` antes de exponer el puerto.

## Prueba de humo

```bash
php tests/smoke.php
```

Arranca un servidor temporal, envía las 6 operaciones con UsernameToken y comprueba que no hay Fault. Contraseña incorrecta o sin token → Fault.

El script autentica siempre con la contraseña de prueba `smoke-local-password`. Para apuntarlo a un campus ya levantado:

```bash
export SMOKE_BASE_URL=https://tu-campus.ejemplo/local/sepe/ws/service.php
php tests/smoke.php
```

Úsalo solo contra un entorno de prueba cuya contraseña WS-Security sea exactamente `smoke-local-password`. El script no lee la contraseña del campus. No lo lances contra producción.

## Ejemplos SOAP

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

**crearCentro** — `DATOS_IDENTIFICATIVOS` (código de centro de longitud 16).

**crearAccion** — árbol de `tests/fixtures/accion_formativa.xml` (`CODIGO_ACCION` de longitud 30). Los NIF, teléfonos y correos de ese fichero son de ejemplo.

**obtenerListaAcciones** — cuerpo vacío del elemento de operación.

**obtenerAccion / eliminarAccion** — `entsal:ID_ACCION` con origen y código.

Ejemplo `curl` contra el servidor local (con la contraseña de `.env.example`):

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

PHP 8.1–8.4, según la rama de Moodle (8.1 en 4.5, 8.3 como mínimo en 5.2 y 5.3), y DOM nativo (fidelidad al WSDL: namespaces `impl` / `entsal` / `salida`, locales unqualified). En Moodle, `$DB` y `get_config`. Sin Moodle, SQLite en `data/`. No se usa NuSOAP. Cómo ejecutar la prueba de humo, PHPUnit y la matriz de CI: [AGENTS.md](AGENTS.md). Producto, diseño, seguridad y el procedimiento de verificación están en `docs/`.

## Estructura

```
version.php settings.php lib.php     Plugin Moodle
db/ install.xml access.php
lang/es|en/local_sepe.php
classes/                             Repos Moodle, enricher, formularios, privacidad
ws/service.php                       Endpoint SOAP (Moodle o arranque local)
wsdl/ProveedorCentroTFWS.wsdl
actions.php action_edit.php users.php UI admin
src/                                 Motor SOAP compartido
bin/serve public/                    Arranque local sin Moodle
tests/smoke.php                      Prueba de humo SOAP
tests/privacy/provider_test.php      PHPUnit de la API de privacidad
.github/workflows/ci.yml             moodle-plugin-ci, Moodle 4.5–5.3
LICENSE                              GNU GPL v3
```

## Licencia

GNU General Public License v3 o posterior. El texto está en [LICENSE](LICENSE). Copyright 2026.
