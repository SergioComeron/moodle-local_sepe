<?php

declare(strict_types=1);

use Sepe\Auth\UsernameTokenAuthenticator;
use Sepe\Config;
use Sepe\Http\Application;
use Sepe\Repository\SqliteAccionRepository;
use Sepe\Repository\SqliteCenterRepository;
use Sepe\Repository\SqliteConnection;
use Sepe\Service\ProveedorCentroHandler;
use Sepe\Soap\ResponseBuilder;
use Sepe\Soap\WsdlPublisher;

require __DIR__ . '/autoload.php';

$projectRoot = dirname(__DIR__);
$config = Config::fromProjectRoot($projectRoot);
$pdo = SqliteConnection::connect($config->sqlitePath);
$responses = new ResponseBuilder();

return new Application(
    $config,
    new UsernameTokenAuthenticator($config->username, $config->password),
    new ProveedorCentroHandler(
        new SqliteCenterRepository($pdo, $config->stubCenter),
        new SqliteAccionRepository($pdo),
        $responses,
    ),
    $responses,
    new WsdlPublisher($config->wsdlPath, $config->soapAddress),
);
