<?php

declare(strict_types=1);

namespace Sepe;

use Sepe\Domain\Center;
use RuntimeException;

final class Config
{
    public function __construct(
        public readonly string $projectRoot,
        public readonly string $soapAddress,
        public readonly string $httpHost,
        public readonly int $httpPort,
        public readonly string $username,
        public readonly string $password,
        public readonly string $sqlitePath,
        public readonly Center $stubCenter,
        public readonly string $wsdlPath,
    ) {
    }

    public static function fromProjectRoot(string $projectRoot): self
    {
        $fileValues = Env::loadFile($projectRoot . '/.env');

        $sqlite = Env::get('SQLITE_PATH', $fileValues, 'data/sepe_stub.sqlite') ?? 'data/sepe_stub.sqlite';
        if (!str_starts_with($sqlite, '/')) {
            $sqlite = $projectRoot . '/' . $sqlite;
        }

        $password = Env::get('SEPE_PASSWORD', $fileValues);
        if ($password === null || $password === '') {
            throw new RuntimeException(
                'Falta SEPE_PASSWORD. Copia .env.example a .env y define una contraseña local.'
            );
        }

        $center = new Center(
            origen: self::pad(Env::get('STUB_ORIGEN_CENTRO', $fileValues, '20') ?? '20', 2, '0'),
            codigo: self::pad(Env::get('STUB_CODIGO_CENTRO', $fileValues, '9999999999000000') ?? '9999999999000000', 16, '0'),
            nombre: Env::get('STUB_NOMBRE_CENTRO', $fileValues, 'Centro formacion stub') ?? 'Centro formacion stub',
            urlPlataforma: Env::get('STUB_URL_PLATAFORMA', $fileValues, 'https://moodle.example.local') ?? 'https://moodle.example.local',
            urlSeguimiento: Env::get('STUB_URL_SEGUIMIENTO', $fileValues, 'https://moodle.example.local/sepe/soap') ?? 'https://moodle.example.local/sepe/soap',
            telefono: Env::get('STUB_TELEFONO', $fileValues, '600000000') ?? '600000000',
            email: Env::get('STUB_EMAIL', $fileValues, 'centro@example.local') ?? 'centro@example.local',
        );

        return new self(
            projectRoot: $projectRoot,
            soapAddress: rtrim(Env::get('SEPE_SOAP_ADDRESS', $fileValues, 'http://127.0.0.1:43123/soap') ?? 'http://127.0.0.1:43123/soap', '/'),
            httpHost: Env::get('SEPE_HTTP_HOST', $fileValues, '127.0.0.1') ?? '127.0.0.1',
            httpPort: (int) (Env::get('SEPE_HTTP_PORT', $fileValues, '43123') ?? '43123'),
            username: Env::get('SEPE_USERNAME', $fileValues, 'SEPE') ?? 'SEPE',
            password: $password,
            sqlitePath: $sqlite,
            stubCenter: $center,
            wsdlPath: $projectRoot . '/wsdl/ProveedorCentroTFWS.wsdl',
        );
    }

    public static function pad(string $value, int $length, string $pad = '0'): string
    {
        return str_pad(substr($value, 0, $length), $length, $pad);
    }
}
