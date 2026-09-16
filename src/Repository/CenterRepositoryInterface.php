<?php

declare(strict_types=1);

namespace Sepe\Repository;

use Sepe\Domain\Center;

/**
 * Contrato de persistencia del centro.
 *
 * Siguiente paso: implementar un adaptador Moodle (datos del centro
 * en configuración o tablas propias) sin cambiar los handlers SOAP.
 */
interface CenterRepositoryInterface
{
    public function find(): ?Center;

    public function save(Center $center): void;
}
