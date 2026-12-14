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
 * Editar documento SEPE de un usuario.
 *
 * @package   local_sepe
 * @copyright 2026
 * @license   http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

require_once(__DIR__ . '/../../config.php');

require_login();
$context = context_system::instance();
require_capability('local/sepe:manage', $context);

$userid = required_param('userid', PARAM_INT);
$user = $DB->get_record('user', ['id' => $userid, 'deleted' => 0], '*', MUST_EXIST);

$PAGE->set_context($context);
$PAGE->set_url(new moodle_url('/local/sepe/user_edit.php', ['userid' => $userid]));
$PAGE->set_pagelayout('admin');
$PAGE->set_title(get_string('edituser', 'local_sepe', fullname($user)));
$PAGE->set_heading(get_string('edituser', 'local_sepe', fullname($user)));

$record = $DB->get_record('local_sepe_user', ['userid' => $userid]);
$form = new \local_sepe\form\user_form();
$defaults = $record ?: (object) [
    'userid' => $userid,
    'documenttype' => 'D',
    'documentnumber' => '',
    'documentletter' => '',
    'keycompetences' => '00',
];
if (!$record && preg_match('/^(\d{8})([A-Za-z])$/', (string) $user->idnumber, $m)) {
    $defaults->documentnumber = $m[1];
    $defaults->documentletter = strtoupper($m[2]);
}
$form->set_data($defaults);

if ($form->is_cancelled()) {
    redirect(new moodle_url('/local/sepe/users.php'));
}

if ($data = $form->get_data()) {
    $data->userid = $userid;
    $data->documentnumber = str_pad(substr($data->documentnumber, 0, 10), 10, '0', STR_PAD_LEFT);
    $data->documentletter = strtoupper(substr($data->documentletter, 0, 1));
    $data->timemodified = time();
    if ($record) {
        $data->id = $record->id;
        $DB->update_record('local_sepe_user', $data);
    } else {
        $DB->insert_record('local_sepe_user', $data);
    }
    redirect(new moodle_url('/local/sepe/users.php'));
}

echo $OUTPUT->header();
$form->display();
echo $OUTPUT->footer();
