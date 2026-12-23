# AGENTS.md — local_sepe

Guía corta para quien modifica este repositorio. El README es la guía de instalación.

Contexto: [docs/PRODUCT.md](docs/PRODUCT.md), [docs/DESIGN.md](docs/DESIGN.md), [docs/SECURITY.md](docs/SECURITY.md), [docs/VERIFY.md](docs/VERIFY.md).

## Qué es

Plugin Moodle `local_sepe`. Expone el servicio SOAP 1.1 `ProveedorCentroTFWS` (Orden TMS/369/2019, Anexo V). El SEPE llama al campus. El plugin no llama a sepe.es y no acredita al centro.

Soporta Moodle 4.5–5.3: `$plugin->requires = 2024100700`, `$plugin->supported = [405, 503]`.

## Estructura

| Ruta | Qué es |
| --- | --- |
| `version.php`, `settings.php`, `lib.php`, `db/`, `lang/`, `classes/`, `actions.php`, `users.php` | Plugin Moodle |
| `ws/service.php` | Endpoint SOAP. Si hay `config.php` de Moodle tres niveles arriba, arranca Moodle. Si no, el motor suelto |
| `src/` | Motor SOAP compartido (PHP plano, SQLite). No sigue el coding style de Moodle |
| `public/`, `bin/serve` | Servidor local sin Moodle |
| `wsdl/ProveedorCentroTFWS.wsdl` | Contrato oficial. No editarlo |
| `tests/smoke.php` | Humo SOAP, fuera de PHPUnit |
| `tests/privacy/provider_test.php` | PHPUnit de la API de privacidad |
| `.moodle-plugin-ci.yml` | Excluye `src/`, `public/`, `bin/`, `wsdl/`, `tests/fixtures/` y `tests/smoke.php` del linter de Moodle |

## Prueba de humo

```bash
php tests/smoke.php
```

Hace falta PHP 8.1+ con `xml`, `sqlite3`, `mbstring` y `curl`. El script levanta un servidor temporal y comprueba las 6 operaciones. No usa la contraseña del campus: autentica con `smoke-local-password`.

## moodle-plugin-ci en local

Hace falta una base de datos (PostgreSQL o MariaDB) y la rama de Moodle que quieras probar.

```bash
composer create-project -n --no-dev --prefer-dist moodlehq/moodle-plugin-ci ci ^4
export PATH="$(pwd)/ci/bin:$PATH"
sudo locale-gen en_AU.UTF-8
export DB=pgsql
export MOODLE_BRANCH=MOODLE_405_STABLE
moodle-plugin-ci install --plugin . --db-host=127.0.0.1
moodle-plugin-ci phplint
moodle-plugin-ci phpcs --max-warnings 0
moodle-plugin-ci phpdoc --max-warnings 0
moodle-plugin-ci validate
moodle-plugin-ci phpunit --fail-on-warning
moodle-plugin-ci behat --profile chrome
```

`phpmd` es informativo y no debe tumbar el trabajo. No hay AMD, JavaScript ni SCSS, así que no se ejecuta Grunt. Behat no tiene features: el comando termina con «No Behat features to run, free pass!».

PHPStan nivel 1 sobre `src/` pasa limpio y está en la CI. No se analiza `classes/`: sin stubs de Moodle (`$DB`, `moodleform`, privacidad) salen más de cien símbolos no encontrados, y montar esos stubs no compensa. El nivel 5 sobre `src/` marca dos avisos de tipos que no son fallos del contrato: `SqliteCenterRepository::find()` siempre devuelve un centro aunque la interfaz permita null, y `idFromArray()` comprueba `is_array` porque el valor llega como `mixed`.

## Matriz de CI

`.github/workflows/ci.yml` corre en `push` y `pull_request`, con `fail-fast: false`. Cada rama estable de 4.5 a 5.3 se prueba en su PHP mínimo y máximo. PostgreSQL y MariaDB entran en las dos puntas, no en las cuatro combinaciones.

| Rama | PHP bajo | PHP alto |
| --- | --- | --- |
| `MOODLE_405_STABLE` | 8.1 + Postgres 13 | 8.3 + MariaDB 10.11 |
| `MOODLE_500_STABLE` | 8.2 + MariaDB 10.11 | 8.4 + Postgres 14 |
| `MOODLE_501_STABLE` | 8.2 + Postgres 15 | 8.4 + MariaDB 10.11 |
| `MOODLE_502_STABLE` | 8.3 + MariaDB 10.11 | 8.4 + Postgres 16 |
| `MOODLE_503_STABLE` | 8.3 + Postgres 17 | 8.4 + MariaDB 11 |

Hay dos jobs aparte, ambos con PHP 8.3: `php tests/smoke.php` y PHPStan nivel 1 sobre `src/`.

## Prueba visible

En un PR, la sección **Prueba** tiene que enseñar algo que se pueda abrir:

- el enlace al run verde de GitHub Actions, o
- la salida de PHPUnit o de Behat, o
- una captura de un Moodle de prueba (ajustes del plugin, acciones o el WSDL en `local/sepe/ws/service.php?wsdl`).

## Reglas de trabajo

- Un fallo que se repite se convierte en regla de linter o en paso de CI, no en un aviso que se ignora a mano.
- Cero excepciones indefinidas: cada `phpcs:ignore` o `phpcs:disable` lleva el motivo y una fecha `Revisar:`.
- Antes de pedir el merge, revisión en frío del diff, ordenada por severidad. Si el cambio toca la interfaz, la prueba incluye una captura.
- El pull request se sigue hasta que la CI está verde. No se pide merge con checks en rojo.
- Los tiempos de CI se comparan con la baseline de `docs/VERIFY.md`. Un job de Moodle por encima de 300 s, o el humo o PHPStan por encima de 60 s, es una alerta.
- Un cambio grande lleva un resumen visual o un diagrama de la decisión.
- El repositorio es de Sergio. Un bot no se apropia del remoto ni cambia ajustes. El merge exige el OK de Sergio.

## Ramas

`main` está protegida. El trabajo entra por pull request con la CI verde. No se fusiona solo.

## Qué no tocar

- No subas secretos: `.env`, contraseñas WS-Security, claves ni certificados. `.env.example` es el único ejemplo y su contraseña es un marcador.
- No modifiques `wsdl/ProveedorCentroTFWS.wsdl`. Es el contrato oficial.
- Los commits los firma Sergio Comerón `<sergio@sergiocomeron.com>`. Ni autor, ni committer, ni `Co-authored-by` pueden ser Cursor o cursoragent.
- No publiques releases ni tags sin el visto bueno de Sergio.
- No subas este repositorio al directorio de plugins de Moodle.
