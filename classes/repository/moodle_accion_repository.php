<?php
// This file is part of Moodle - https://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.

namespace local_sepe\repository;

defined('MOODLE_INTERNAL') || die();

use local_sepe\moodle\course_enricher;
use Sepe\Domain\ActionId;
use Sepe\Repository\AccionRepositoryInterface;
use Sepe\Repository\ActionRecord;

/**
 * Acciones en tablas del plugin, enriquecidas con Moodle si hay courseid.
 */
final class moodle_accion_repository implements AccionRepositoryInterface {

    /** @var course_enricher */
    private $enricher;

    public function __construct(?course_enricher $enricher = null) {
        $this->enricher = $enricher ?? new course_enricher();
    }

    public function find(ActionId $id): ?array {
        global $DB;
        $row = $DB->get_record('local_sepe_action', [
            'origen' => $id->origen,
            'codigo' => $id->codigo,
        ]);
        if (!$row) {
            return null;
        }
        $accion = ActionRecord::toPayload($row);
        return $this->enricher->enrich($accion, (int) $row->courseid);
    }

    public function listIds(): array {
        global $DB;
        $rows = $DB->get_records('local_sepe_action', null, 'timecreated ASC, origen ASC, codigo ASC', 'id, origen, codigo');
        $ids = [];
        foreach ($rows as $row) {
            $ids[] = new ActionId((string) $row->origen, (string) $row->codigo);
        }
        return $ids;
    }

    public function save(ActionId $id, array $accionFormativa): void {
        global $DB;
        $existing = $DB->get_record('local_sepe_action', [
            'origen' => $id->origen,
            'codigo' => $id->codigo,
        ]);
        $courseid = $existing ? (int) $existing->courseid : 0;
        $fields = ActionRecord::fromPayload($id, $accionFormativa, $courseid);
        $now = time();
        if ($existing) {
            unset($fields['timecreated']);
            $fields['id'] = $existing->id;
            $fields['timemodified'] = $now;
            $fields['courseid'] = $courseid;
            $DB->update_record('local_sepe_action', (object) $fields);
            return;
        }
        $fields['timecreated'] = $now;
        $fields['timemodified'] = $now;
        $DB->insert_record('local_sepe_action', (object) $fields);
    }

    public function delete(ActionId $id): bool {
        global $DB;
        $params = ['origen' => $id->origen, 'codigo' => $id->codigo];
        if (!$DB->record_exists('local_sepe_action', $params)) {
            return false;
        }
        $DB->delete_records('local_sepe_action', $params);
        return true;
    }

    public function count(): int {
        global $DB;
        return $DB->count_records('local_sepe_action');
    }
}
