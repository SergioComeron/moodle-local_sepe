<?php

declare(strict_types=1);

/**
 * Prueba de humo: UsernameToken + las 6 operaciones sin SOAP Fault.
 *
 *   php tests/smoke.php
 *
 * Arranca un servidor temporal salvo que SMOKE_BASE_URL esté definido.
 */

$root = dirname(__DIR__);
require $root . '/src/autoload.php';

$baseUrl = getenv('SMOKE_BASE_URL') ?: '';
$startedPid = null;
$tmpDir = null;

$password = 'smoke-local-password';
$username = 'SEPE';

if ($baseUrl === '') {
    $tmpDir = sys_get_temp_dir() . '/sepe-soap-smoke-' . bin2hex(random_bytes(4));
    mkdir($tmpDir, 0775, true);
    $port = random_int(43200, 43999);

    $envFile = $tmpDir . '/.env';
    file_put_contents($envFile, <<<ENV
SEPE_SOAP_ADDRESS=http://127.0.0.1:{$port}/soap
SEPE_HTTP_HOST=127.0.0.1
SEPE_HTTP_PORT={$port}
SEPE_USERNAME={$username}
SEPE_PASSWORD={$password}
SQLITE_PATH={$tmpDir}/sepe_stub.sqlite
STUB_ORIGEN_CENTRO=20
STUB_CODIGO_CENTRO=9999999999000000
STUB_NOMBRE_CENTRO=Centro formacion stub
STUB_URL_PLATAFORMA=https://moodle.example.local
STUB_URL_SEGUIMIENTO=https://moodle.example.local/sepe/soap
STUB_TELEFONO=600000000
STUB_EMAIL=centro@example.local
ENV);

    $cmd = [
        PHP_BINARY,
        '-S',
        '127.0.0.1:' . $port,
        '-t',
        $root . '/public',
        $root . '/public/router.php',
    ];
    $descriptors = [
        0 => ['pipe', 'r'],
        1 => ['file', $tmpDir . '/server.log', 'w'],
        2 => ['file', $tmpDir . '/server.log', 'a'],
    ];
    $childEnv = getenv();
    if (!is_array($childEnv)) {
        $childEnv = [];
    }
    $childEnv = array_merge($childEnv, [
        'SEPE_PASSWORD' => $password,
        'SEPE_USERNAME' => $username,
        'SEPE_SOAP_ADDRESS' => "http://127.0.0.1:{$port}/soap",
        'SQLITE_PATH' => $tmpDir . '/sepe_stub.sqlite',
        'STUB_ORIGEN_CENTRO' => '20',
        'STUB_CODIGO_CENTRO' => '9999999999000000',
        'STUB_NOMBRE_CENTRO' => 'Centro formacion stub',
        'STUB_URL_PLATAFORMA' => 'https://moodle.example.local',
        'STUB_URL_SEGUIMIENTO' => 'https://moodle.example.local/sepe/soap',
        'STUB_TELEFONO' => '600000000',
        'STUB_EMAIL' => 'centro@example.local',
    ]);
    $proc = proc_open($cmd, $descriptors, $pipes, $root, $childEnv);
    if (!is_resource($proc)) {
        fwrite(STDERR, "No se pudo arrancar el servidor PHP.\n");
        exit(1);
    }
    $status = proc_get_status($proc);
    $startedPid = $status['pid'] ?? null;
    $baseUrl = "http://127.0.0.1:{$port}/soap";

    $ready = false;
    for ($i = 0; $i < 40; $i++) {
        usleep(100_000);
        $ping = @file_get_contents($baseUrl);
        if ($ping !== false) {
            $ready = true;
            break;
        }
    }
    if (!$ready) {
        fwrite(STDERR, "El servidor no respondió en {$baseUrl}\n");
        if (is_file($tmpDir . '/server.log')) {
            fwrite(STDERR, file_get_contents($tmpDir . '/server.log') ?: '');
        }
        stop_server($startedPid);
        exit(1);
    }
}

register_shutdown_function(static function () use ($startedPid): void {
    stop_server($startedPid);
});

$failures = 0;
$accionXml = file_get_contents($root . '/tests/fixtures/accion_formativa.xml');
if ($accionXml === false) {
    fwrite(STDERR, "Falta tests/fixtures/accion_formativa.xml\n");
    exit(1);
}

$centerBody = <<<XML
<impl:crearCentro xmlns:impl="http://impl.ws.application.proveedorcentro.meyss.spee.es" xmlns:entsal="http://entsal.bean.domain.common.proveedorcentro.meyss.spee.es">
  <entsal:DATOS_IDENTIFICATIVOS>
    <ID_CENTRO>
      <ORIGEN_CENTRO>20</ORIGEN_CENTRO>
      <CODIGO_CENTRO>9999999999000000</CODIGO_CENTRO>
    </ID_CENTRO>
    <NOMBRE_CENTRO>Centro formacion stub</NOMBRE_CENTRO>
    <URL_PLATAFORMA>https://moodle.example.local</URL_PLATAFORMA>
    <URL_SEGUIMIENTO>https://moodle.example.local/sepe/soap</URL_SEGUIMIENTO>
    <TELEFONO>600000000</TELEFONO>
    <EMAIL>centro@example.local</EMAIL>
  </entsal:DATOS_IDENTIFICATIVOS>
</impl:crearCentro>
XML;

$idAccionBody = <<<XML
<impl:obtenerAccion xmlns:impl="http://impl.ws.application.proveedorcentro.meyss.spee.es" xmlns:entsal="http://entsal.bean.domain.common.proveedorcentro.meyss.spee.es">
  <entsal:ID_ACCION>
    <ORIGEN_ACCION>20</ORIGEN_ACCION>
    <CODIGO_ACCION>201428001000000000000000000000</CODIGO_ACCION>
  </entsal:ID_ACCION>
</impl:obtenerAccion>
XML;

$shortCenterBody = <<<XML
<impl:crearCentro xmlns:impl="http://impl.ws.application.proveedorcentro.meyss.spee.es" xmlns:entsal="http://entsal.bean.domain.common.proveedorcentro.meyss.spee.es">
  <entsal:DATOS_IDENTIFICATIVOS>
    <ID_CENTRO>
      <ORIGEN_CENTRO>20</ORIGEN_CENTRO>
      <CODIGO_CENTRO>123</CODIGO_CENTRO>
    </ID_CENTRO>
    <NOMBRE_CENTRO>Centro truncado</NOMBRE_CENTRO>
    <URL_PLATAFORMA>https://moodle.example.local</URL_PLATAFORMA>
    <URL_SEGUIMIENTO>https://moodle.example.local/sepe/soap</URL_SEGUIMIENTO>
    <TELEFONO>600000000</TELEFONO>
    <EMAIL>centro@example.local</EMAIL>
  </entsal:DATOS_IDENTIFICATIVOS>
</impl:crearCentro>
XML;

$overlongCenterBody = <<<XML
<impl:crearCentro xmlns:impl="http://impl.ws.application.proveedorcentro.meyss.spee.es" xmlns:entsal="http://entsal.bean.domain.common.proveedorcentro.meyss.spee.es">
  <entsal:DATOS_IDENTIFICATIVOS>
    <ID_CENTRO>
      <ORIGEN_CENTRO>20</ORIGEN_CENTRO>
      <CODIGO_CENTRO>12345678901234567</CODIGO_CENTRO>
    </ID_CENTRO>
    <NOMBRE_CENTRO>Centro largo</NOMBRE_CENTRO>
    <URL_PLATAFORMA>https://moodle.example.local</URL_PLATAFORMA>
    <URL_SEGUIMIENTO>https://moodle.example.local/sepe/soap</URL_SEGUIMIENTO>
    <TELEFONO>600000000</TELEFONO>
    <EMAIL>centro@example.local</EMAIL>
  </entsal:DATOS_IDENTIFICATIVOS>
</impl:crearCentro>
XML;

$shortAccionBody = <<<XML
<impl:crearAccion xmlns:impl="http://impl.ws.application.proveedorcentro.meyss.spee.es" xmlns:entsal="http://entsal.bean.domain.common.proveedorcentro.meyss.spee.es">
  <entsal:ACCION_FORMATIVA>
    <ID_ACCION>
      <ORIGEN_ACCION>20</ORIGEN_ACCION>
      <CODIGO_ACCION>SHORT</CODIGO_ACCION>
    </ID_ACCION>
    <SITUACION>10</SITUACION>
    <DESCRIPCION_ACCION>
      <DENOMINACION_ACCION>Truncada</DENOMINACION_ACCION>
    </DESCRIPCION_ACCION>
  </entsal:ACCION_FORMATIVA>
</impl:crearAccion>
XML;

$overlongAccionBody = <<<XML
<impl:crearAccion xmlns:impl="http://impl.ws.application.proveedorcentro.meyss.spee.es" xmlns:entsal="http://entsal.bean.domain.common.proveedorcentro.meyss.spee.es">
  <entsal:ACCION_FORMATIVA>
    <ID_ACCION>
      <ORIGEN_ACCION>20</ORIGEN_ACCION>
      <CODIGO_ACCION>1234567890123456789012345678901</CODIGO_ACCION>
    </ID_ACCION>
    <SITUACION>10</SITUACION>
    <DESCRIPCION_ACCION>
      <DENOMINACION_ACCION>Demasiado larga</DENOMINACION_ACCION>
    </DESCRIPCION_ACCION>
  </entsal:ACCION_FORMATIVA>
</impl:crearAccion>
XML;

$unknownIdBody = <<<XML
<impl:obtenerAccion xmlns:impl="http://impl.ws.application.proveedorcentro.meyss.spee.es" xmlns:entsal="http://entsal.bean.domain.common.proveedorcentro.meyss.spee.es">
  <entsal:ID_ACCION>
    <ORIGEN_ACCION>20</ORIGEN_ACCION>
    <CODIGO_ACCION>999999999999999999999999999999</CODIGO_ACCION>
  </entsal:ID_ACCION>
</impl:obtenerAccion>
XML;

$cases = [
    [
        'name' => 'auth: password incorrecta → Fault',
        'body' => '<impl:obtenerDatosCentro xmlns:impl="http://impl.ws.application.proveedorcentro.meyss.spee.es"/>',
        'user' => $username,
        'pass' => 'wrong-password',
        'expectFault' => true,
        'responseLocal' => null,
    ],
    [
        'name' => 'auth: sin UsernameToken → Fault',
        'body' => '<impl:obtenerDatosCentro xmlns:impl="http://impl.ws.application.proveedorcentro.meyss.spee.es"/>',
        'user' => null,
        'pass' => null,
        'expectFault' => true,
        'responseLocal' => null,
    ],
    [
        'name' => 'auth: usuario incorrecto → Fault',
        'body' => '<impl:obtenerDatosCentro xmlns:impl="http://impl.ws.application.proveedorcentro.meyss.spee.es"/>',
        'user' => 'NOT-SEPE',
        'pass' => $password,
        'expectFault' => true,
        'responseLocal' => null,
    ],
    [
        'name' => 'auth: password vacía → Fault',
        'body' => '<impl:obtenerDatosCentro xmlns:impl="http://impl.ws.application.proveedorcentro.meyss.spee.es"/>',
        'user' => $username,
        'pass' => '',
        'expectFault' => true,
        'responseLocal' => null,
    ],
    [
        'name' => 'obtenerDatosCentro',
        'body' => '<impl:obtenerDatosCentro xmlns:impl="http://impl.ws.application.proveedorcentro.meyss.spee.es"/>',
        'user' => $username,
        'pass' => $password,
        'expectFault' => false,
        'responseLocal' => 'RESPUESTA_DATOS_CENTRO',
        'expectCodigo' => 0,
        'extra' => ['DATOS_IDENTIFICATIVOS', 'CODIGO_RETORNO'],
    ],
    [
        'name' => 'crearCentro',
        'body' => $centerBody,
        'user' => $username,
        'pass' => $password,
        'expectFault' => false,
        'responseLocal' => 'RESPUESTA_DATOS_CENTRO',
        'expectCodigo' => 0,
        'extra' => ['DATOS_IDENTIFICATIVOS'],
    ],
    [
        'name' => 'crearCentro: CODIGO_CENTRO dentro de maxLength 16 → código 0',
        'body' => $shortCenterBody,
        'user' => $username,
        'pass' => $password,
        'expectFault' => false,
        'responseLocal' => 'RESPUESTA_DATOS_CENTRO',
        'expectCodigo' => 0,
        'extra' => ['CODIGO_CENTRO', '123'],
    ],
    [
        'name' => 'crearCentro: CODIGO_CENTRO sobre maxLength 16 → código 2',
        'body' => $overlongCenterBody,
        'user' => $username,
        'pass' => $password,
        'expectFault' => false,
        'responseLocal' => 'RESPUESTA_DATOS_CENTRO',
        'expectCodigo' => 2,
        'extra' => ['CODIGO_RETORNO'],
    ],
    [
        'name' => 'crearCentro: cuerpo vacío → código 2',
        'body' => '<impl:crearCentro xmlns:impl="http://impl.ws.application.proveedorcentro.meyss.spee.es"/>',
        'user' => $username,
        'pass' => $password,
        'expectFault' => false,
        'responseLocal' => 'RESPUESTA_DATOS_CENTRO',
        'expectCodigo' => 2,
        'extra' => ['CODIGO_RETORNO'],
    ],
    [
        'name' => 'obtenerListaAcciones (inicial)',
        'body' => '<impl:obtenerListaAcciones xmlns:impl="http://impl.ws.application.proveedorcentro.meyss.spee.es"/>',
        'user' => $username,
        'pass' => $password,
        'expectFault' => false,
        'responseLocal' => 'RESPUESTA_OBT_LISTA_ACCIONES',
        'expectCodigo' => 0,
        'extra' => ['CODIGO_RETORNO'],
    ],
    [
        'name' => 'crearAccion: CODIGO_ACCION dentro de maxLength 30 → código 0',
        'body' => $shortAccionBody,
        'user' => $username,
        'pass' => $password,
        'expectFault' => false,
        'responseLocal' => 'RESPUESTA_OBT_ACCION',
        'expectCodigo' => 0,
        'extra' => ['CODIGO_ACCION', 'SHORT'],
    ],
    [
        'name' => 'crearAccion: CODIGO_ACCION sobre maxLength 30 → código 2',
        'body' => $overlongAccionBody,
        'user' => $username,
        'pass' => $password,
        'expectFault' => false,
        'responseLocal' => 'RESPUESTA_OBT_ACCION',
        'expectCodigo' => 2,
        'extra' => ['CODIGO_RETORNO'],
    ],
    [
        'name' => 'crearAccion',
        'body' => '<impl:crearAccion xmlns:impl="http://impl.ws.application.proveedorcentro.meyss.spee.es">' . $accionXml . '</impl:crearAccion>',
        'user' => $username,
        'pass' => $password,
        'expectFault' => false,
        'responseLocal' => 'RESPUESTA_OBT_ACCION',
        'expectCodigo' => 0,
        'extra' => ['ACCION_FORMATIVA', 'DENOMINACION_ACCION'],
    ],
    [
        'name' => 'crearAccion duplicada → código 1',
        'body' => '<impl:crearAccion xmlns:impl="http://impl.ws.application.proveedorcentro.meyss.spee.es">' . $accionXml . '</impl:crearAccion>',
        'user' => $username,
        'pass' => $password,
        'expectFault' => false,
        'responseLocal' => 'RESPUESTA_OBT_ACCION',
        'expectCodigo' => 1,
        'extra' => ['Accion existente'],
    ],
    [
        'name' => 'obtenerListaAcciones (con acción)',
        'body' => '<impl:obtenerListaAcciones xmlns:impl="http://impl.ws.application.proveedorcentro.meyss.spee.es"/>',
        'user' => $username,
        'pass' => $password,
        'expectFault' => false,
        'responseLocal' => 'RESPUESTA_OBT_LISTA_ACCIONES',
        'expectCodigo' => 0,
        'extra' => ['ID_ACCION', '201428001000000000000000000000'],
    ],
    [
        'name' => 'obtenerAccion',
        'body' => $idAccionBody,
        'user' => $username,
        'pass' => $password,
        'expectFault' => false,
        'responseLocal' => 'RESPUESTA_OBT_ACCION',
        'expectCodigo' => 0,
        'extra' => ['ACCION_FORMATIVA', 'Curso stub de ofimatica'],
    ],
    [
        'name' => 'obtenerAccion: ID desconocido → código 2',
        'body' => $unknownIdBody,
        'user' => $username,
        'pass' => $password,
        'expectFault' => false,
        'responseLocal' => 'RESPUESTA_OBT_ACCION',
        'expectCodigo' => 2,
        'extra' => ['CODIGO_RETORNO'],
    ],
    [
        'name' => 'obtenerAccion: sin ID_ACCION → código 2',
        'body' => '<impl:obtenerAccion xmlns:impl="http://impl.ws.application.proveedorcentro.meyss.spee.es"/>',
        'user' => $username,
        'pass' => $password,
        'expectFault' => false,
        'responseLocal' => 'RESPUESTA_OBT_ACCION',
        'expectCodigo' => 2,
        'extra' => ['CODIGO_RETORNO'],
    ],
    [
        'name' => 'eliminarAccion: ID desconocido → código 2',
        'body' => str_replace('obtenerAccion', 'eliminarAccion', $unknownIdBody),
        'user' => $username,
        'pass' => $password,
        'expectFault' => false,
        'responseLocal' => 'RESPUESTA_ELIMINAR_ACCION',
        'expectCodigo' => 2,
        'extra' => ['CODIGO_RETORNO'],
    ],
    [
        'name' => 'eliminarAccion',
        'body' => str_replace('obtenerAccion', 'eliminarAccion', $idAccionBody),
        'user' => $username,
        'pass' => $password,
        'expectFault' => false,
        'responseLocal' => 'RESPUESTA_ELIMINAR_ACCION',
        'expectCodigo' => 0,
        'extra' => ['CODIGO_RETORNO'],
    ],
];

foreach ($cases as $case) {
    $envelope = soap_envelope($case['body'], $case['user'], $case['pass']);
    [$status, $xml] = post_soap($baseUrl, $envelope, (string) preg_replace('/^.*<impl:(\w+).*$/s', '$1', $case['body']));
    $ok = assert_case($case, $status, $xml);
    $mark = $ok ? 'OK' : 'KO';
    echo "[{$mark}] {$case['name']}\n";
    if (!$ok) {
        $failures++;
        echo "      HTTP {$status}\n";
        echo '      ' . trim(preg_replace('/\s+/', ' ', $xml) ?? $xml) . "\n";
    }
}

// XML mal formado → Fault controlado (sin fatal PHP).
[$malStatus, $malXml] = post_soap($baseUrl, '<<<not-xml>>>', 'obtenerDatosCentro');
$malOk = $malStatus >= 400 && (str_contains($malXml, 'Fault') || str_contains($malXml, 'faultstring'));
echo $malOk ? "[OK] XML mal formado → Fault\n" : "[KO] XML mal formado → Fault\n";
if (!$malOk) {
    $failures++;
    echo "      HTTP {$malStatus} " . trim(preg_replace('/\s+/', ' ', $malXml) ?? $malXml) . "\n";
}

// Content-Type incorrecto: no debe petar (Fault o respuesta de negocio).
[$ctStatus, $ctXml] = post_soap_with_content_type(
    $baseUrl,
    soap_envelope('<impl:obtenerDatosCentro xmlns:impl="http://impl.ws.application.proveedorcentro.meyss.spee.es"/>', $username, $password),
    'obtenerDatosCentro',
    'application/json',
);
$ctOk = $ctStatus > 0 && !str_contains($ctXml, 'Fatal error') && !str_contains($ctXml, 'Parse error');
echo $ctOk ? "[OK] Content-Type incorrecto controlado\n" : "[KO] Content-Type incorrecto controlado\n";
if (!$ctOk) {
    $failures++;
}

// ETIQUETA_ERROR padded a 250 (XSD mensaje_error).
[$padStatus, $padXml] = post_soap(
    $baseUrl,
    soap_envelope('<impl:obtenerDatosCentro xmlns:impl="http://impl.ws.application.proveedorcentro.meyss.spee.es"/>', $username, $password),
    'obtenerDatosCentro',
);
$padOk = $padStatus === 200
    && preg_match('/<ETIQUETA_ERROR>(.*?)<\\/ETIQUETA_ERROR>/s', $padXml, $pm)
    && mb_strlen($pm[1]) === 250;
echo $padOk ? "[OK] ETIQUETA_ERROR longitud 250\n" : "[KO] ETIQUETA_ERROR longitud 250\n";
if (!$padOk) {
    $failures++;
}

$wsdl = @file_get_contents($baseUrl . '?wsdl');
$wsdlOk = is_string($wsdl)
    && str_contains($wsdl, 'ProveedorCentroTFWS')
    && str_contains($wsdl, 'soap:address')
    && str_contains($wsdl, htmlspecialchars($baseUrl, ENT_XML1 | ENT_QUOTES));
echo $wsdlOk ? "[OK] WSDL soap:address\n" : "[KO] WSDL soap:address\n";
if (!$wsdlOk) {
    $failures++;
}

if ($failures > 0) {
    echo "\nFallos: {$failures}\n";
    exit(1);
}

echo "\nTodas las comprobaciones pasaron contra {$baseUrl}\n";
exit(0);

/**
 * @param array<string, mixed> $case
 */
function assert_case(array $case, int $status, string $xml): bool
{
    $hasFault = str_contains($xml, '<soap:Fault') || str_contains($xml, ':Fault');
    if ($case['expectFault']) {
        return $hasFault && $status >= 400;
    }
    if ($hasFault || $status !== 200) {
        return false;
    }
    if (!is_string($case['responseLocal']) || !str_contains($xml, $case['responseLocal'])) {
        return false;
    }
    foreach ($case['extra'] ?? [] as $needle) {
        if (!str_contains($xml, (string) $needle)) {
            return false;
        }
    }
    if (!str_contains($xml, 'CODIGO_RETORNO')) {
        return false;
    }
    if (array_key_exists('expectCodigo', $case)) {
        if (!preg_match('/<CODIGO_RETORNO>(-?\d+)<\/CODIGO_RETORNO>/', $xml, $m)) {
            return false;
        }
        if ((int) $m[1] !== (int) $case['expectCodigo']) {
            return false;
        }
    }
    if (!empty($case['checkEtiquetaPad'])) {
        if (!preg_match('/<ETIQUETA_ERROR>(.*?)<\/ETIQUETA_ERROR>/s', $xml, $em)) {
            return false;
        }
        if (mb_strlen($em[1]) !== 250) {
            return false;
        }
    }

    return true;
}

function soap_envelope(string $body, ?string $user, ?string $pass): string
{
    $header = '';
    if ($user !== null && $pass !== null) {
        $header = <<<XML
  <soap:Header>
    <wsse:Security xmlns:wsse="http://docs.oasis-open.org/wss/2004/01/oasis-200401-wss-wssecurity-secext-1.0.xsd">
      <wsse:UsernameToken>
        <wsse:Username>{$user}</wsse:Username>
        <wsse:Password Type="http://docs.oasis-open.org/wss/2004/01/oasis-200401-wss-username-token-profile-1.0#PasswordText">{$pass}</wsse:Password>
      </wsse:UsernameToken>
    </wsse:Security>
  </soap:Header>
XML;
    }

    return <<<XML
<?xml version="1.0" encoding="UTF-8"?>
<soap:Envelope xmlns:soap="http://schemas.xmlsoap.org/soap/envelope/">
{$header}
  <soap:Body>
    {$body}
  </soap:Body>
</soap:Envelope>
XML;
}

/**
 * @return array{0:int,1:string}
 */
function post_soap(string $url, string $envelope, string $soapAction): array
{
    return post_soap_with_content_type($url, $envelope, $soapAction, 'text/xml; charset=utf-8');
}

/**
 * @return array{0:int,1:string}
 */
function post_soap_with_content_type(string $url, string $envelope, string $soapAction, string $contentType): array
{
    $ch = curl_init($url);
    curl_setopt_array($ch, [
        CURLOPT_POST => true,
        CURLOPT_POSTFIELDS => $envelope,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_HTTPHEADER => [
            'Content-Type: ' . $contentType,
            'SOAPAction: "' . $soapAction . '"',
        ],
        CURLOPT_TIMEOUT => 5,
    ]);
    $body = curl_exec($ch);
    $status = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
    if ($body === false) {
        $body = curl_error($ch);
        $status = 0;
    }
    curl_close($ch);

    return [$status, (string) $body];
}

function stop_server(?int $pid): void
{
    if ($pid === null || $pid <= 0) {
        return;
    }
    if (function_exists('posix_kill')) {
        @posix_kill($pid, SIGTERM);
        usleep(50_000);
        @posix_kill($pid, SIGKILL);
    }
}
