<?php

declare(strict_types=1);

namespace Sepe\Soap;

use RuntimeException;

final class WsdlPublisher
{
    public function __construct(
        private readonly string $wsdlPath,
        private readonly string $soapAddress,
    ) {
    }

    public function contents(): string
    {
        $xml = file_get_contents($this->wsdlPath);
        if ($xml === false) {
            throw new RuntimeException('No se pudo leer el WSDL.');
        }

        $location = htmlspecialchars($this->soapAddress, ENT_XML1 | ENT_QUOTES);
        $count = 0;
        $rewritten = preg_replace_callback(
            '/(<soap:address\s+location=")[^"]*(")/',
            static function (array $m) use ($location): string {
                return $m[1] . $location . $m[2];
            },
            $xml,
            1,
            $count,
        );

        if (!is_string($rewritten) || $count !== 1) {
            throw new RuntimeException('No se pudo reescribir soap:address.');
        }

        return $rewritten;
    }
}
