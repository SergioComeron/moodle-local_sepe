<?php

declare(strict_types=1);

namespace Sepe\Repository;

use PDO;
use Sepe\Domain\ActionId;

final class SqliteAccionRepository implements AccionRepositoryInterface
{
    public function __construct(private readonly PDO $pdo)
    {
    }

    public function find(ActionId $id): ?array
    {
        $stmt = $this->pdo->prepare(
            'SELECT * FROM local_sepe_action WHERE origen = :origen AND codigo = :codigo'
        );
        $stmt->execute(['origen' => $id->origen, 'codigo' => $id->codigo]);
        $row = $stmt->fetch();
        if ($row === false) {
            return null;
        }

        return ActionRecord::toPayload($row);
    }

    public function listIds(): array
    {
        $rows = $this->pdo->query(
            'SELECT origen, codigo FROM local_sepe_action ORDER BY timecreated, origen, codigo'
        )->fetchAll();
        $ids = [];
        foreach ($rows as $row) {
            $ids[] = new ActionId((string) $row['origen'], (string) $row['codigo']);
        }

        return $ids;
    }

    public function save(ActionId $id, array $accionFormativa): void
    {
        $existing = $this->pdo->prepare(
            'SELECT courseid FROM local_sepe_action WHERE origen = :origen AND codigo = :codigo'
        );
        $existing->execute(['origen' => $id->origen, 'codigo' => $id->codigo]);
        $row = $existing->fetch();
        $courseid = $row ? (int) $row['courseid'] : 0;
        $fields = ActionRecord::fromPayload($id, $accionFormativa, $courseid);
        $now = time();
        $stmt = $this->pdo->prepare(
            <<<SQL
            INSERT INTO local_sepe_action (
                origen, codigo, courseid, situation, specialtyorigin, professionalarea, specialtycode,
                duration, startdate, enddate, fullitinerary, financingtype, attendees,
                name, generalinfo, schedule, requirements, contact, payload, timecreated, timemodified
            ) VALUES (
                :origen, :codigo, :courseid, :situation, :specialtyorigin, :professionalarea, :specialtycode,
                :duration, :startdate, :enddate, :fullitinerary, :financingtype, :attendees,
                :name, :generalinfo, :schedule, :requirements, :contact, :payload, :timecreated, :timemodified
            )
            ON CONFLICT(origen, codigo) DO UPDATE SET
                situation = excluded.situation,
                specialtyorigin = excluded.specialtyorigin,
                professionalarea = excluded.professionalarea,
                specialtycode = excluded.specialtycode,
                duration = excluded.duration,
                startdate = excluded.startdate,
                enddate = excluded.enddate,
                fullitinerary = excluded.fullitinerary,
                financingtype = excluded.financingtype,
                attendees = excluded.attendees,
                name = excluded.name,
                generalinfo = excluded.generalinfo,
                schedule = excluded.schedule,
                requirements = excluded.requirements,
                contact = excluded.contact,
                payload = excluded.payload,
                timemodified = excluded.timemodified
            SQL
        );
        $stmt->execute([
            ...$fields,
            'timecreated' => $now,
            'timemodified' => $now,
        ]);
    }

    public function delete(ActionId $id): bool
    {
        $stmt = $this->pdo->prepare(
            'DELETE FROM local_sepe_action WHERE origen = :origen AND codigo = :codigo'
        );
        $stmt->execute(['origen' => $id->origen, 'codigo' => $id->codigo]);

        return $stmt->rowCount() > 0;
    }

    public function count(): int
    {
        return (int) $this->pdo->query('SELECT COUNT(*) FROM local_sepe_action')->fetchColumn();
    }
}
