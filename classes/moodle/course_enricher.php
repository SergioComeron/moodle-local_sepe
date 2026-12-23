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

namespace local_sepe\moodle;

defined('MOODLE_INTERNAL') || die();

global $CFG;
require_once($CFG->libdir . '/completionlib.php');
require_once($CFG->libdir . '/gradelib.php');

/**
 * Completa ACCION_FORMATIVA con matrículas, completion, notas y logs de Moodle.
 *
 * @package   local_sepe
 * @copyright 2026
 * @license   http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
final class course_enricher {
    /**
     * Fill an action payload with data from a Moodle course.
     *
     * @param array $accion ACCION_FORMATIVA payload.
     * @param int $courseid Moodle course id. Values below 2 are ignored.
     * @return array
     */
    public function enrich(array $accion, int $courseid): array {
        if ($courseid <= 1 || !class_exists(\context_course::class)) {
            return $accion;
        }
        $course = get_course($courseid);
        if (!$course) {
            return $accion;
        }

        if (
            empty($accion['DESCRIPCION_ACCION']['DENOMINACION_ACCION']) ||
                $accion['DESCRIPCION_ACCION']['DENOMINACION_ACCION'] === '-'
        ) {
            $accion['DESCRIPCION_ACCION']['DENOMINACION_ACCION'] = format_string($course->fullname);
        }
        if (empty($accion['FECHA_INICIO']) || $accion['FECHA_INICIO'] === '01/01/1970') {
            $accion['FECHA_INICIO'] = self::format_sepe_date((int) $course->startdate);
        }
        if (!empty($course->enddate)) {
            $accion['FECHA_FIN'] = self::format_sepe_date((int) $course->enddate);
        }

        $participants = $this->participants_from_course($course, $accion);
        if ($participants !== []) {
            $accion['PARTICIPANTES'] = ['PARTICIPANTE' => $participants];
            $accion['NUMERO_ASISTENTES'] = count($participants);
        }

        $uso = $this->usage_from_logs($courseid);
        if ($uso !== [] && !empty($accion['ESPECIALIDADES_ACCION']['ESPECIALIDAD'])) {
            $specs = $accion['ESPECIALIDADES_ACCION']['ESPECIALIDAD'];
            $list = array_is_list($specs) ? $specs : [$specs];
            foreach ($list as $i => $spec) {
                if (!isset($spec['USO']) || $spec['USO'] === [] || $spec['USO'] === '') {
                    $list[$i]['USO'] = $uso;
                }
            }
            $accion['ESPECIALIDADES_ACCION']['ESPECIALIDAD'] = count($list) === 1 ? $list[0] : $list;
        }

        return $accion;
    }

    /**
     * Build PARTICIPANTE nodes from course enrolments.
     *
     * @param \stdClass $course Moodle course.
     * @param array $accion ACCION_FORMATIVA payload.
     * @return array
     */
    private function participants_from_course(\stdClass $course, array $accion): array {
        global $DB;

        $context = \context_course::instance((int) $course->id);
        $users = get_enrolled_users($context, '', 0, 'u.id, u.firstname, u.lastname, u.idnumber, u.username');
        $principal = is_array($accion['ID_ESPECIALIDAD_PRINCIPAL'] ?? null)
            ? $accion['ID_ESPECIALIDAD_PRINCIPAL']
            : [
                'ORIGEN_ESPECIALIDAD' => '00',
                'AREA_PROFESIONAL' => '0000',
                'CODIGO_ESPECIALIDAD' => '00000000000000',
            ];

        $completion = null;
        if (\completion_info::is_enabled_for_site()) {
            $completion = new \completion_info($course);
        }
        $gradeitem = null;
        if (class_exists(\grade_item::class)) {
            $gradeitem = \grade_item::fetch_course_item((int) $course->id);
        }

        $out = [];
        foreach ($users as $user) {
            $doc = $this->document_for_user((int) $user->id, (string) $user->idnumber);
            if ($doc === null) {
                continue;
            }
            $mapping = $DB->get_record('local_sepe_user', ['userid' => $user->id]);
            $result = [];
            if ($completion && $completion->is_enabled() && $completion->is_course_complete((int) $user->id)) {
                $result['RESULTADO_FINAL'] = '1';
            }
            if ($gradeitem) {
                $grade = \grade_grade::fetch(['itemid' => $gradeitem->id, 'userid' => $user->id]);
                if ($grade && $grade->finalgrade !== null) {
                    $result['CALIFICACION_FINAL'] = (int) round((float) $grade->finalgrade);
                    $result['PUNTUACION_FINAL'] = (int) round((float) $grade->finalgrade);
                }
            }
            $keycompetences = (is_object($mapping) && isset($mapping->keycompetences) && $mapping->keycompetences !== '')
                ? (string) $mapping->keycompetences
                : '00';
            $out[] = [
                'ID_PARTICIPANTE' => $doc,
                'INDICADOR_COMPETENCIAS_CLAVE' => $keycompetences,
                'CONTRATO_FORMACION' => [],
                'ESPECIALIDADES_PARTICIPANTE' => [
                    'ESPECIALIDAD' => [
                        'ID_ESPECIALIDAD' => $principal,
                        'TUTORIAS_PRESENCIALES' => [],
                        'EVALUACION_FINAL' => [],
                        'RESULTADOS' => $result,
                    ],
                ],
            ];
        }

        return $out;
    }

    /**
     * Resolve a participant document from the plugin table or the user idnumber.
     *
     * @param int $userid Moodle user id.
     * @param string $idnumber User idnumber, used when no plugin row exists.
     * @return array|null
     */
    private function document_for_user(int $userid, string $idnumber): ?array {
        global $DB;
        $row = $DB->get_record('local_sepe_user', ['userid' => $userid]);
        if ($row) {
            return [
                'TIPO_DOCUMENTO' => (string) $row->documenttype,
                'NUM_DOCUMENTO' => str_pad(substr((string) $row->documentnumber, 0, 10), 10, '0', STR_PAD_LEFT),
                'LETRA_NIF' => strtoupper(substr((string) $row->documentletter, 0, 1)),
            ];
        }
        $idnumber = strtoupper(preg_replace('/\s+/', '', $idnumber) ?? '');
        if (preg_match('/^(\d{8})([A-Z])$/', $idnumber, $m)) {
            return [
                'TIPO_DOCUMENTO' => 'D',
                'NUM_DOCUMENTO' => str_pad($m[1], 10, '0', STR_PAD_LEFT),
                'LETRA_NIF' => $m[2],
            ];
        }
        return null;
    }

    /**
     * Count log events into SEPE usage bands.
     *
     * @param int $courseid Moodle course id.
     * @return array
     */
    private function usage_from_logs(int $courseid): array {
        global $DB;
        if (!$DB->get_manager()->table_exists('logstore_standard_log')) {
            return [];
        }
        $sql = "SELECT
                    SUM(CASE
                        WHEN CAST(strftime('%H', datetime(timecreated, 'unixepoch')) AS INTEGER) < 14
                        THEN 1 ELSE 0 END) AS manana,
                    SUM(CASE
                        WHEN CAST(strftime('%H', datetime(timecreated, 'unixepoch')) AS INTEGER) >= 14
                         AND CAST(strftime('%H', datetime(timecreated, 'unixepoch')) AS INTEGER) < 21
                        THEN 1 ELSE 0 END) AS tarde,
                    SUM(CASE
                        WHEN CAST(strftime('%H', datetime(timecreated, 'unixepoch')) AS INTEGER) >= 21
                          OR CAST(strftime('%H', datetime(timecreated, 'unixepoch')) AS INTEGER) < 6
                        THEN 1 ELSE 0 END) AS noche,
                    COUNT(*) AS total,
                    COUNT(DISTINCT userid) AS users
                FROM {logstore_standard_log}
                WHERE courseid = :courseid AND origin = 'web'";
        try {
            $row = $DB->get_record_sql($sql, ['courseid' => $courseid]);
        } catch (\Throwable $e) {
            // Strftime is SQLite-only. MySQL and Postgres use a plain event count.
            $row = $DB->get_record_sql(
                "SELECT COUNT(*) AS total, COUNT(DISTINCT userid) AS users
                   FROM {logstore_standard_log}
                  WHERE courseid = :courseid",
                ['courseid' => $courseid]
            );
            if (!$row) {
                return [];
            }
            return [
                'SEGUIMIENTO_EVALUACION' => [
                    'NUM_PARTICIPANTES' => (int) $row->users,
                    'NUMERO_ACTIVIDADES_APRENDIZAJE' => 0,
                    'NUMERO_INTENTOS' => (int) $row->total,
                    'NUMERO_ACTIVIDADES_EVALUACION' => 0,
                ],
            ];
        }
        if (!$row || (int) $row->total === 0) {
            return [];
        }
        return [
            'HORARIO_MANANA' => [
                'NUM_PARTICIPANTES' => (int) $row->users,
                'NUMERO_ACCESOS' => (int) $row->manana,
                'DURACION_TOTAL' => (int) $row->manana,
            ],
            'HORARIO_TARDE' => [
                'NUM_PARTICIPANTES' => (int) $row->users,
                'NUMERO_ACCESOS' => (int) $row->tarde,
                'DURACION_TOTAL' => (int) $row->tarde,
            ],
            'HORARIO_NOCHE' => [
                'NUM_PARTICIPANTES' => (int) $row->users,
                'NUMERO_ACCESOS' => (int) $row->noche,
                'DURACION_TOTAL' => (int) $row->noche,
            ],
            'SEGUIMIENTO_EVALUACION' => [
                'NUM_PARTICIPANTES' => (int) $row->users,
                'NUMERO_ACTIVIDADES_APRENDIZAJE' => 0,
                'NUMERO_INTENTOS' => (int) $row->total,
                'NUMERO_ACTIVIDADES_EVALUACION' => 0,
            ],
        ];
    }

    /**
     * Format a Unix timestamp as a SEPE date.
     *
     * @param int $timestamp Unix timestamp.
     * @return string Date as dd/mm/yyyy.
     */
    public static function format_sepe_date(int $timestamp): string {
        if ($timestamp <= 0) {
            return '01/01/1970';
        }
        return date('d/m/Y', $timestamp);
    }
}
