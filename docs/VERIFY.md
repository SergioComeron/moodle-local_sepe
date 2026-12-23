# Verificación — local_sepe

Procedimiento repetible. Un cambio no está listo si falla cualquiera de los pasos que le aplican.

## 1. Humo del motor

```bash
php tests/smoke.php
```

Debe terminar con `Todas las comprobaciones pasaron`. Cubre UsernameToken (contraseña mala, token ausente, usuario malo, contraseña vacía) y las seis operaciones, más XML mal formado y el `soap:address` del WSDL. Contraseña del script: `smoke-local-password`.

## 2. moodle-plugin-ci

Con la base de datos y `MOODLE_BRANCH` de una rama soportada (ver `AGENTS.md`):

```bash
moodle-plugin-ci phplint
moodle-plugin-ci phpmd
moodle-plugin-ci phpcs --max-warnings 0
moodle-plugin-ci phpdoc --max-warnings 0
moodle-plugin-ci validate
moodle-plugin-ci savepoints
moodle-plugin-ci mustache
moodle-plugin-ci phpunit --fail-on-warning
moodle-plugin-ci behat --profile chrome
```

`phpmd` puede informar y no tumba la CI. Behat no tiene features: la salida esperada es `No Behat features to run, free pass!`. PHPUnit cubre la API de privacidad (3 tests). Grunt no aplica: no hay AMD, JavaScript ni SCSS.

PHPStan nivel 1 sobre `src/` tiene que salir limpio. Las clases del plugin no entran en ese análisis: sin stubs de Moodle aparecen cientos de símbolos no encontrados.

## 3. Kit oficial ProvCentTFVal

Esto se hace contra un Moodle de prueba, no en la CI.

1. Instalar el plugin y configurar centro, usuario `SEPE` y una contraseña de laboratorio, distinta de producción.
2. Publicar `https://campus-de-prueba/local/sepe/ws/service.php` solo en ese entorno.
3. Apuntar `ProvCentTFVal` a esa URL, con el mismo usuario y contraseña.
4. El resultado aceptable es 0 KO. Cualquier KO se anota con la operación y el `CODIGO_RETORNO` antes de cambiar el motor.
5. No ejecutar el kit contra un campus real ni con la contraseña de producción.

La CI no incluye el kit. El humo y PHPUnit no lo sustituyen.

## 4. Tiempos de CI

Baseline del run verde `51428802210` (23 de diciembre de 2026, commit `b7b20ec`):

| Job | Duración |
| --- | --- |
| Humo | 9 s |
| PHPStan nivel 1 sobre `src/` | 16 s |
| Jobs Moodle | 91–152 s |
| El más lento | 152 s (`MOODLE_503_STABLE` / PHP 8.3 / pgsql) |

Umbral de alerta: un job de Moodle por encima de 300 s, o el humo o PHPStan por encima de 60 s. Eso es algo más del doble del job más lento de esta baseline. Si se supera, se mira el log antes de dar el cambio por bueno. No se baja el listón de phpcs, PHPUnit ni PHPStan para recuperar tiempo.
