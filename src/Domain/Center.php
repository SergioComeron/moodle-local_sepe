<?php

declare(strict_types=1);

namespace Sepe\Domain;

final class Center
{
    public const ORIGEN_LENGTH = 2;
    /** XSD: maxLength 16 (no longitud fija). */
    public const CODIGO_MAX_LENGTH = 16;

    public function __construct(
        public readonly string $origen,
        public readonly string $codigo,
        public readonly string $nombre,
        public readonly string $urlPlataforma,
        public readonly string $urlSeguimiento,
        public readonly string $telefono,
        public readonly string $email,
    ) {
    }

    /**
     * @param array<string, mixed> $datos
     */
    public static function fromDatosIdentificativos(array $datos): self
    {
        $id = is_array($datos['ID_CENTRO'] ?? null) ? $datos['ID_CENTRO'] : [];

        return new self(
            origen: (string) ($id['ORIGEN_CENTRO'] ?? ''),
            codigo: (string) ($id['CODIGO_CENTRO'] ?? ''),
            nombre: (string) ($datos['NOMBRE_CENTRO'] ?? ''),
            urlPlataforma: (string) ($datos['URL_PLATAFORMA'] ?? ''),
            urlSeguimiento: (string) ($datos['URL_SEGUIMIENTO'] ?? ''),
            telefono: (string) ($datos['TELEFONO'] ?? ''),
            email: (string) ($datos['EMAIL'] ?? ''),
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toDatosIdentificativos(): array
    {
        return [
            'ID_CENTRO' => [
                'ORIGEN_CENTRO' => $this->origen,
                'CODIGO_CENTRO' => $this->codigo,
            ],
            'NOMBRE_CENTRO' => $this->nombre,
            'URL_PLATAFORMA' => $this->urlPlataforma,
            'URL_SEGUIMIENTO' => $this->urlSeguimiento,
            'TELEFONO' => $this->telefono,
            'EMAIL' => $this->email,
        ];
    }

    /**
     * Completo según XSD: origen length=2, codigo maxLength=16, campos obligatorios no vacíos.
     */
    public function isComplete(): bool
    {
        $codigoLen = mb_strlen($this->codigo, 'UTF-8');

        return mb_strlen($this->origen, 'UTF-8') === self::ORIGEN_LENGTH
            && $codigoLen >= 1
            && $codigoLen <= self::CODIGO_MAX_LENGTH
            && $this->nombre !== ''
            && $this->urlPlataforma !== ''
            && $this->urlSeguimiento !== ''
            && $this->telefono !== ''
            && $this->email !== '';
    }
}
