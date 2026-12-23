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
 * Mapeo de documentos SEPE de usuarios Moodle.
 *
 * @package   local_sepe
 * @copyright 2026
 * @license   http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

require_once(__DIR__ . '/../../config.php');

require_login();
$context = context_system::instance();
require_capability('local/sepe:manage', $context);

$PAGE->set_context($context);
$PAGE->set_url(new moodle_url('/local/sepe/users.php'));
$PAGE->set_pagelayout('admin');
$PAGE->set_title(get_string('manageusers', 'local_sepe'));
$PAGE->set_heading(get_string('manageusers', 'local_sepe'));

$sql = "SELECT s.*, u.firstname, u.lastname, u.idnumber, u.username
          FROM {local_sepe_user} s
          JOIN {user} u ON u.id = s.userid
      ORDER BY u.lastname, u.firstname";
$records = $DB->get_records_sql($sql);

echo $OUTPUT->header();
echo $OUTPUT->notification(get_string('disclaimer', 'local_sepe'), 'warning');
echo html_writer::div(get_string('settingsinfo', 'local_sepe'));

echo html_writer::start_tag('form', ['method' => 'get', 'action' => (new moodle_url('/local/sepe/user_edit.php'))->out(false)]);
echo html_writer::tag('label', get_string('add'), ['for' => 'userid']);
echo html_writer::empty_tag('input', [
    'type' => 'number',
    'name' => 'userid',
    'id' => 'userid',
    'required' => 'required',
    'class' => 'form-control',
    'style' => 'max-width:12rem;display:inline-block',
    'placeholder' => 'userid',
]);
echo html_writer::empty_tag('input', [
    'type' => 'submit',
    'value' => get_string('add'),
    'class' => 'btn btn-primary',
]);
echo html_writer::end_tag('form');

if (!$records) {
    echo $OUTPUT->notification(get_string('nousers', 'local_sepe'), 'info');
} else {
    $table = new html_table();
    $table->head = [
        get_string('user'),
        get_string('documenttype', 'local_sepe'),
        get_string('documentnumber', 'local_sepe'),
        get_string('documentletter', 'local_sepe'),
        '',
    ];
    foreach ($records as $record) {
        $table->data[] = [
            fullname($record) . ' (' . s($record->username) . ')',
            s($record->documenttype),
            s($record->documentnumber),
            s($record->documentletter),
            html_writer::link(
                new moodle_url('/local/sepe/user_edit.php', ['userid' => $record->userid]),
                get_string('edit')
            ),
        ];
    }
    echo html_writer::table($table);
}

echo $OUTPUT->footer();
