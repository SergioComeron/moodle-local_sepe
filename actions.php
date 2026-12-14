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

/**
 * Listado de acciones formativas SEPE.
 *
 * @package   local_sepe
 * @copyright 2026
 * @license   http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

require_once(__DIR__ . '/../../config.php');

require_login();
$context = context_system::instance();
require_capability('local/sepe:manage', $context);

$courseid = optional_param('courseid', 0, PARAM_INT);
$delete = optional_param('delete', 0, PARAM_INT);
$confirm = optional_param('confirm', 0, PARAM_BOOL);

$PAGE->set_context($context);
$PAGE->set_url(new moodle_url('/local/sepe/actions.php', $courseid ? ['courseid' => $courseid] : []));
$PAGE->set_pagelayout('admin');
$PAGE->set_title(get_string('manageactions', 'local_sepe'));
$PAGE->set_heading(get_string('manageactions', 'local_sepe'));

if ($delete) {
    require_sesskey();
    $record = $DB->get_record('local_sepe_action', ['id' => $delete], '*', MUST_EXIST);
    if ($confirm) {
        $DB->delete_records('local_sepe_action', ['id' => $delete]);
        redirect($PAGE->url, get_string('deleteaction', 'local_sepe'));
    }
    echo $OUTPUT->header();
    echo $OUTPUT->confirm(
        get_string('confirmdelete', 'local_sepe') . ' ' . s($record->origen . '-' . $record->codigo),
        new moodle_url('/local/sepe/actions.php', ['delete' => $delete, 'confirm' => 1, 'sesskey' => sesskey()]),
        $PAGE->url
    );
    echo $OUTPUT->footer();
    exit;
}

$params = [];
$sql = "SELECT a.*, c.fullname
          FROM {local_sepe_action} a
     LEFT JOIN {course} c ON c.id = a.courseid";
if ($courseid) {
    $sql .= " WHERE a.courseid = :courseid";
    $params['courseid'] = $courseid;
}
$sql .= " ORDER BY a.timemodified DESC";
$records = $DB->get_records_sql($sql, $params);

echo $OUTPUT->header();
echo $OUTPUT->notification(get_string('disclaimer', 'local_sepe'), 'warning');
echo html_writer::div(
    html_writer::link(
        new moodle_url('/local/sepe/action_edit.php'),
        get_string('addaction', 'local_sepe'),
        ['class' => 'btn btn-primary']
    ) . ' ' .
    html_writer::link(
        new moodle_url('/local/sepe/users.php'),
        get_string('manageusers', 'local_sepe'),
        ['class' => 'btn btn-secondary']
    )
);

if (!$records) {
    echo $OUTPUT->notification(get_string('noactions', 'local_sepe'), 'info');
} else {
    $table = new html_table();
    $table->head = [
        get_string('origenaccion', 'local_sepe'),
        get_string('codigoaccion', 'local_sepe'),
        get_string('actionname', 'local_sepe'),
        get_string('linkedcourse', 'local_sepe'),
        get_string('startdate', 'local_sepe'),
        '',
    ];
    foreach ($records as $record) {
        $edit = html_writer::link(
            new moodle_url('/local/sepe/action_edit.php', ['id' => $record->id]),
            get_string('edit')
        );
        $del = html_writer::link(
            new moodle_url('/local/sepe/actions.php', ['delete' => $record->id, 'sesskey' => sesskey()]),
            get_string('delete')
        );
        $course = $record->courseid
            ? format_string($record->fullname ?: get_string('linkedcourse', 'local_sepe') . ' #' . $record->courseid)
            : get_string('nocourse', 'local_sepe');
        $table->data[] = [
            s($record->origen),
            s($record->codigo),
            s($record->name),
            $course,
            s($record->startdate),
            $edit . ' · ' . $del,
        ];
    }
    echo html_writer::table($table);
}

echo $OUTPUT->footer();
