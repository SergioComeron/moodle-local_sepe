<?php

declare(strict_types=1);

namespace Sepe\Http;

use Sepe\Auth\AuthenticationException;
use Sepe\Auth\UsernameTokenAuthenticator;
use Sepe\Config;
use Sepe\Service\ProveedorCentroHandler;
use Sepe\Soap\RequestParser;
use Sepe\Soap\ResponseBuilder;
use Sepe\Soap\WsdlPublisher;
use Throwable;

final class Application
{
    public function __construct(
        private readonly Config $config,
        private readonly UsernameTokenAuthenticator $auth,
        private readonly ProveedorCentroHandler $handler,
        private readonly ResponseBuilder $responses,
        private readonly WsdlPublisher $wsdl,
    ) {
    }

    public function run(): void
    {
        $method = strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET');
        $path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
        $path = is_string($path) ? rtrim($path, '/') : '';
        if ($path === '') {
            $path = '/';
        }

        $query = [];
        parse_str((string) ($_SERVER['QUERY_STRING'] ?? ''), $query);
        $wantsWsdl = array_key_exists('wsdl', $query) || $path === '/wsdl';

        if ($method === 'GET' && $wantsWsdl) {
            $this->send('200 OK', 'text/xml; charset=utf-8', $this->wsdl->contents());

            return;
        }

        if ($method === 'GET' && $this->isEndpointPath($path)) {
            $this->send('200 OK', 'text/html; charset=utf-8', $this->landingPage());

            return;
        }

        if ($method !== 'POST' || !$this->isEndpointPath($path)) {
            $this->send('404 Not Found', 'text/plain; charset=utf-8', "Not found\n");

            return;
        }

        $xml = file_get_contents('php://input') ?: '';

        try {
            $request = RequestParser::parse($xml);
            $this->auth->authenticate($request->document);
            $body = $this->handler->handle($request);
            $this->send('200 OK', 'text/xml; charset=utf-8', $body);
        } catch (AuthenticationException $e) {
            $this->send(
                '500 Internal Server Error',
                'text/xml; charset=utf-8',
                $this->responses->fault('soap:Client', $e->getMessage()),
            );
        } catch (\InvalidArgumentException|\RuntimeException $e) {
            // Errores de cliente / parseo SOAP: mensaje seguro y acotado.
            $this->send(
                '500 Internal Server Error',
                'text/xml; charset=utf-8',
                $this->responses->fault('soap:Client', $e->getMessage()),
            );
        } catch (Throwable $e) {
            // No filtrar detalles internos (rutas, SQL, stack) al cliente SOAP.
            $this->send(
                '500 Internal Server Error',
                'text/xml; charset=utf-8',
                $this->responses->fault('soap:Server', 'Error interno del servicio.'),
            );
        }
    }

    private function isEndpointPath(string $path): bool
    {
        return $path === '/'
            || $path === '/soap'
            || str_ends_with($path, '/ws/service.php')
            || str_ends_with($path, '/service.php');
    }

    private function send(string $status, string $contentType, string $body): void
    {
        header('HTTP/1.1 ' . $status);
        header('Content-Type: ' . $contentType);
        header('X-Content-Type-Options: nosniff');
        echo $body;
    }

    private function landingPage(): string
    {
        $address = htmlspecialchars($this->config->soapAddress, ENT_QUOTES);
        $wsdlUrl = htmlspecialchars($this->config->soapAddress . '?wsdl', ENT_QUOTES);

        return <<<HTML
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>ProveedorCentroTFWS — local_sepe</title>
  <style>
    :root { color-scheme: light dark; }
    body { font-family: Georgia, "Times New Roman", serif; margin: 0; line-height: 1.5; }
    main { max-width: 42rem; margin: 0 auto; padding: 2rem 1.25rem 3rem; }
    h1 { font-size: 1.6rem; margin-bottom: 0.4rem; }
    .lede { color: #444; }
    aside { border-left: 4px solid #b45309; padding: 0.75rem 1rem; background: #fff7ed; margin: 1.5rem 0; }
    code, pre { font-family: ui-monospace, SFMono-Regular, Menlo, Consolas, monospace; font-size: 0.9rem; }
    pre { overflow: auto; padding: 0.75rem; background: #111; color: #f5f5f4; }
    ul { padding-left: 1.2rem; }
    a { color: inherit; }
    @media (prefers-color-scheme: dark) {
      .lede { color: #bbb; }
      aside { background: #2a1a0a; }
    }
  </style>
</head>
<body>
  <main>
    <h1>Servicio SOAP de seguimiento SEPE</h1>
    <p class="lede">Plugin Moodle <code>local_sepe</code>: conector SOAP <code>ProveedorCentroTFWS</code> (Orden TMS/369/2019, Anexo V). El SEPE llama a este endpoint; no es un cliente hacia sepe.es.</p>
    <aside>
      <strong>No es un plugin oficial del SEPE ni una acreditación.</strong>
      Implementa el contrato técnico de la Orden TMS/369/2019 (<code>ProveedorCentroTFWS</code>)
      y supera el kit <code>ProvCentTFVal</code> en entornos de prueba.
      La inscripción, la acreditación y el cumplimiento normativo siguen siendo responsabilidad del centro.
      Se distribuye bajo GPL v3, tal cual y sin garantía.
      <a href="https://sergiocomeron.com/sepe/docs/">Documentación</a>
      · <a href="https://sergiocomeron.com/sepe/">Información</a>
    </aside>
    <p>Endpoint SOAP 1.1 (document/literal): <code>{$address}</code></p>
    <p>WSDL servido (con <code>soap:address</code> reescrito): <a href="{$wsdlUrl}">{$wsdlUrl}</a></p>
    <h2>Operaciones</h2>
    <ul>
      <li><code>crearCentro</code></li>
      <li><code>obtenerDatosCentro</code></li>
      <li><code>crearAccion</code></li>
      <li><code>obtenerListaAcciones</code></li>
      <li><code>obtenerAccion</code></li>
      <li><code>eliminarAccion</code></li>
    </ul>
    <p>Autenticación: WS-Security UsernameToken Profile 1.0, <code>PasswordText</code>, usuario <code>SEPE</code>.</p>
    <p>En Moodle los datos salen de la configuración del plugin, las tablas <code>local_sepe_*</code> y, si la acción tiene curso, de matrículas, completion, calificaciones y logs. Ver el README.</p>
  </main>
</body>
</html>
HTML;
    }
}
