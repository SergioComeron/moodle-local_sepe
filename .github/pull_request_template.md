## Qué cambia

## Por qué

## Prueba

Obligatorio. Enlaza o pega algo que se pueda abrir y que demuestre que funciona. Vale una de estas:

- Enlace al run verde de GitHub Actions.
- Salida de PHPUnit o de Behat (o de `php tests/smoke.php` si el cambio es del motor suelto).
- Captura de un Moodle de prueba si el cambio toca la interfaz: ajustes del plugin, acciones formativas o el WSDL servido.

## Revisión en frío (por severidad)

Relee el diff antes de pedir el merge. Anota los hallazgos de más grave a menos grave, o escribe «sin hallazgos».

## Resumen visual / decisiones

Si el cambio es grande, un diagrama o un resumen de las decisiones. Si es pequeño, «no aplica».

## Riesgo

- [ ] No hay secretos, contraseñas ni certificados en el diff.
- [ ] `wsdl/` no cambia, salvo que Sergio haya pedido un contrato nuevo.
- [ ] No es un release ni una subida al directorio de plugins de Moodle.
- [ ] El merge espera el OK de Sergio.
