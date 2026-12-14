<?php
// This file is part of Moodle - https://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// Moodle is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle.  If not, see <https://www.gnu.org/licenses/>.

namespace local_sepe\repository;

defined('MOODLE_INTERNAL') || die(); // phpcs:ignore moodle.Files.MoodleInternal.MoodleInternalNotNeeded

use local_sepe\moodle\course_enricher;
use Sepe\Domain\ActionId;
use Sepe\Repository\AccionRepositoryInterface;
use Sepe\Repository\ActionRecord;

/**
 * Acciones en tablas del plugin, enriquecidas con Moodle si hay courseid.
 *
 * @package   local_sepe
 * @copyright 2026
 * @license   http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
final class moodle_accion_repository implements AccionRepositoryInterface {
    /** @var course_enricher */
    private $enricher;

    /**
     * Create the repository.
     *
     * @param course_enricher|null $enricher Enricher used to merge course data.
     */
    public function __construct(?course_enricher $enricher = null) {
        $this->enricher = $enricher ?? new course_enricher();
    }

    /**
     * Load one action and merge Moodle course data when a course is linked.
     *
     * @param ActionId $id Action identity.
     * @return array|null
     */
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

    /**
     * List action ids in creation order.
     *
     * The name matches AccionRepositoryInterface in the standalone engine.
     *
     * @return ActionId[]
     */
    public function listIds(): array { // phpcs:ignore moodle.NamingConventions.ValidFunctionName.LowercaseMethod
        global $DB;
        $rows = $DB->get_records('local_sepe_action', null, 'id ASC', 'id, origen, codigo');
        $ids = [];
        foreach ($rows as $row) {
            $ids[] = new ActionId((string) $row->origen, (string) $row->codigo);
        }
        return $ids;
    }

    /**
     * Insert or update an action from the SOAP payload.
     *
     * @param ActionId $id Action identity.
     * @param array $accionformativa ACCION_FORMATIVA payload.
     */
    public function save(ActionId $id, array $accionformativa): void {
        global $DB;
        $existing = $DB->get_record('local_sepe_action', [
            'origen' => $id->origen,
            'codigo' => $id->codigo,
        ]);
        $courseid = $existing ? (int) $existing->courseid : 0;
        $fields = ActionRecord::fromPayload($id, $accionformativa, $courseid);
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

    /**
     * Delete an action.
     *
     * @param ActionId $id Action identity.
     * @return bool True when a row was deleted.
     */
    public function delete(ActionId $id): bool {
        global $DB;
        $params = ['origen' => $id->origen, 'codigo' => $id->codigo];
        if (!$DB->record_exists('local_sepe_action', $params)) {
            return false;
        }
        $DB->delete_records('local_sepe_action', $params);
        return true;
    }

    /**
     * Count stored actions.
     *
     * @return int
     */
    public function count(): int {
        global $DB;
        return $DB->count_records('local_sepe_action');
    }
}
