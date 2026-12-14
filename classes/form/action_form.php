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
 * Alta/edición de acción formativa SEPE.
 *
 * @package   local_sepe
 * @copyright 2026
 * @license   http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class action_form extends \moodleform {
    /**
     * Form definition.
     */
    public function definition() {
        $mform = $this->_form;

        $mform->addElement('hidden', 'id');
        $mform->setType('id', PARAM_INT);

        $mform->addElement('text', 'origen', get_string('origenaccion', 'local_sepe'), ['size' => 4]);
        $mform->setType('origen', PARAM_ALPHANUM);
        $mform->addRule('origen', null, 'required', null, 'client');
        $mform->setDefault('origen', '20');

        $mform->addElement('text', 'codigo', get_string('codigoaccion', 'local_sepe'), ['size' => 32]);
        $mform->setType('codigo', PARAM_RAW_TRIMMED);
        $mform->addRule('codigo', null, 'required', null, 'client');

        $mform->addElement('text', 'courseid', get_string('linkedcourse', 'local_sepe'));
        $mform->setType('courseid', PARAM_INT);
        $mform->setDefault('courseid', 0);
        $mform->addHelpButton('courseid', 'linkedcourse', 'local_sepe');

        $mform->addElement('text', 'name', get_string('actionname', 'local_sepe'), ['size' => 60]);
        $mform->setType('name', PARAM_TEXT);
        $mform->addRule('name', null, 'required', null, 'client');

        $mform->addElement('text', 'situation', get_string('situation', 'local_sepe'), ['size' => 4]);
        $mform->setType('situation', PARAM_ALPHANUM);
        $mform->setDefault('situation', '10');

        $mform->addElement('text', 'duration', get_string('duration', 'local_sepe'));
        $mform->setType('duration', PARAM_INT);
        $mform->setDefault('duration', 0);

        $mform->addElement('text', 'startdate', get_string('startdate', 'local_sepe'));
        $mform->setType('startdate', PARAM_RAW_TRIMMED);
        $mform->setDefault('startdate', date('d/m/Y'));

        $mform->addElement('text', 'enddate', get_string('enddate', 'local_sepe'));
        $mform->setType('enddate', PARAM_RAW_TRIMMED);
        $mform->setDefault('enddate', date('d/m/Y'));

        $mform->addElement('select', 'fullitinerary', get_string('fullitinerary', 'local_sepe'), [
            'SI' => 'SI',
            'NO' => 'NO',
        ]);
        $mform->setType('fullitinerary', PARAM_ALPHA);

        $mform->addElement('text', 'financingtype', get_string('financingtype', 'local_sepe'), ['size' => 4]);
        $mform->setType('financingtype', PARAM_ALPHANUM);
        $mform->setDefault('financingtype', '10');

        $mform->addElement('text', 'attendees', get_string('attendees', 'local_sepe'));
        $mform->setType('attendees', PARAM_INT);
        $mform->setDefault('attendees', 0);

        $mform->addElement('text', 'specialtyorigin', get_string('specialtyorigin', 'local_sepe'), ['size' => 4]);
        $mform->setType('specialtyorigin', PARAM_ALPHANUM);
        $mform->setDefault('specialtyorigin', '20');

        $mform->addElement('text', 'professionalarea', get_string('professionalarea', 'local_sepe'), ['size' => 6]);
        $mform->setType('professionalarea', PARAM_ALPHANUM);

        $mform->addElement('text', 'specialtycode', get_string('specialtycode', 'local_sepe'), ['size' => 16]);
        $mform->setType('specialtycode', PARAM_RAW_TRIMMED);

        $mform->addElement('textarea', 'generalinfo', get_string('generalinfo', 'local_sepe'), ['rows' => 3, 'cols' => 60]);
        $mform->setType('generalinfo', PARAM_TEXT);
        $mform->addElement('textarea', 'schedule', get_string('schedule', 'local_sepe'), ['rows' => 3, 'cols' => 60]);
        $mform->setType('schedule', PARAM_TEXT);
        $mform->addElement('textarea', 'requirements', get_string('requirements', 'local_sepe'), ['rows' => 3, 'cols' => 60]);
        $mform->setType('requirements', PARAM_TEXT);
        $mform->addElement('textarea', 'contact', get_string('contact', 'local_sepe'), ['rows' => 2, 'cols' => 60]);
        $mform->setType('contact', PARAM_TEXT);

        $this->add_action_buttons();
    }
}
