<?php

declare(strict_types=1);

namespace Sepe\Domain;

final class ActionId
{
    public const ORIGEN_LENGTH = 2;
    /** XSD: maxLength 30 (no longitud fija). */
    public const CODIGO_MAX_LENGTH = 30;

    public function __construct(
        public readonly string $origen,
        public readonly string $codigo,
    ) {
    }

    /**
     * Completo según XSD: ORIGEN_ACCION length=2, CODIGO_ACCION maxLength=30 y no vacío.
     */
    public function isComplete(): bool
    {
        $codigoLen = mb_strlen($this->codigo, 'UTF-8');

        return mb_strlen($this->origen, 'UTF-8') === self::ORIGEN_LENGTH
            && $codigoLen >= 1
            && $codigoLen <= self::CODIGO_MAX_LENGTH;
    }
}
