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
 * Crear o editar una acción formativa SEPE.
 *
 * @package   local_sepe
 * @copyright 2026
 * @license   http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

require_once(__DIR__ . '/../../config.php');
require_once(__DIR__ . '/src/autoload.php');

use Sepe\Domain\ActionId;
use Sepe\Repository\ActionRecord;

require_login();
$context = context_system::instance();
require_capability('local/sepe:manage', $context);

$id = optional_param('id', 0, PARAM_INT);

$PAGE->set_context($context);
$PAGE->set_url(new moodle_url('/local/sepe/action_edit.php', $id ? ['id' => $id] : []));
$PAGE->set_pagelayout('admin');
$PAGE->set_title(get_string('editaction', 'local_sepe'));
$PAGE->set_heading(get_string('editaction', 'local_sepe'));

$record = $id ? $DB->get_record('local_sepe_action', ['id' => $id], '*', MUST_EXIST) : null;
$form = new \local_sepe\form\action_form();
if ($record) {
    $form->set_data($record);
}

if ($form->is_cancelled()) {
    redirect(new moodle_url('/local/sepe/actions.php'));
}

if ($data = $form->get_data()) {
    $data->origen = str_pad(substr($data->origen, 0, 2), 2, '0');
    $data->codigo = str_pad(substr($data->codigo, 0, 30), 30, '0');
    $data->courseid = (int) ($data->courseid ?? 0);
    $payload = ActionRecord::payloadFromFields((array) $data + ['payload' => $record->payload ?? '']);
    $fields = ActionRecord::fromPayload(new ActionId($data->origen, $data->codigo), $payload, $data->courseid);
    $now = time();
    if ($record) {
        $fields['id'] = $record->id;
        $fields['timemodified'] = $now;
        $fields['timecreated'] = $record->timecreated;
        $DB->update_record('local_sepe_action', (object) $fields);
    } else {
        $fields['timecreated'] = $now;
        $fields['timemodified'] = $now;
        $DB->insert_record('local_sepe_action', (object) $fields);
    }
    redirect(new moodle_url('/local/sepe/actions.php'));
}

echo $OUTPUT->header();
$form->display();
echo $OUTPUT->footer();
