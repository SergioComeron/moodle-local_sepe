<?php

declare(strict_types=1);

namespace Sepe\Domain;

final class ActionId
{
    public const ORIGEN_LENGTH = 2;
    public const CODIGO_LENGTH = 30;

    public function __construct(
        public readonly string $origen,
        public readonly string $codigo,
    ) {
    }

    /**
     * Completo según longitudes XSD (ORIGEN_ACCION = 2, CODIGO_ACCION = 30).
     */
    public function isComplete(): bool
    {
        return mb_strlen($this->origen, 'UTF-8') === self::ORIGEN_LENGTH
            && mb_strlen($this->codigo, 'UTF-8') === self::CODIGO_LENGTH;
    }
}
