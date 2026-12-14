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

namespace local_sepe\form;

defined('MOODLE_INTERNAL') || die();

global $CFG;
require_once($CFG->libdir . '/formslib.php');

/**
 * Documento SEPE de un usuario Moodle.
 *
 * @package   local_sepe
 * @copyright 2026
 * @license   http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class user_form extends \moodleform {
    /**
     * Form definition.
     */
    public function definition() {
        $mform = $this->_form;
        $mform->addElement('hidden', 'userid');
        $mform->setType('userid', PARAM_INT);

        $mform->addElement('select', 'documenttype', get_string('documenttype', 'local_sepe'), [
            'D' => 'D (DNI)',
            'E' => 'E',
            'U' => 'U',
            'W' => 'W',
            'G' => 'G',
            'H' => 'H',
        ]);
        $mform->setType('documenttype', PARAM_ALPHA);

        $mform->addElement('text', 'documentnumber', get_string('documentnumber', 'local_sepe'), ['size' => 12]);
        $mform->setType('documentnumber', PARAM_RAW_TRIMMED);
        $mform->addRule('documentnumber', null, 'required', null, 'client');

        $mform->addElement('text', 'documentletter', get_string('documentletter', 'local_sepe'), ['size' => 2]);
        $mform->setType('documentletter', PARAM_ALPHA);
        $mform->addRule('documentletter', null, 'required', null, 'client');

        $mform->addElement('text', 'keycompetences', get_string('keycompetences', 'local_sepe'), ['size' => 4]);
        $mform->setType('keycompetences', PARAM_ALPHANUM);
        $mform->setDefault('keycompetences', '00');

        $this->add_action_buttons();
    }
}
