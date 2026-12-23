<?php

declare(strict_types=1);

namespace Sepe\Repository;

use Sepe\Domain\ActionId;

/**
 * Contrato de persistencia de acciones formativas.
 *
 * Siguiente paso: adaptador Moodle que proyecte cursos, matrículas,
 * progreso y tutores al árbol ACCION_FORMATIVA del WSDL.
 *
 * El payload se guarda como array asociativo (nombres locales del XSD)
 * para no acoplar el SOAP a un esquema relacional todavía.
 */
interface AccionRepositoryInterface
{
    /**
     * @return array<string, mixed>|null
     */
    public function find(ActionId $id): ?array;

    /**
     * @return list<ActionId>
     */
    public function list_ids(): array;

    /**
     * @param array<string, mixed> $accionFormativa
     */
    public function save(ActionId $id, array $accionFormativa): void;

    public function delete(ActionId $id): bool;

    public function count(): int;
}
