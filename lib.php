<?php
// This file is part of Moodle - https://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.

/**
 * Callbacks for local_sepe.
 *
 * @package   local_sepe
 * @copyright 2026
 * @license   http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

/**
 * Course admin link to SEPE mapping.
 *
 * @param settings_navigation $settingsnav
 * @param context $context
 * @return void
 */
function local_sepe_extend_settings_navigation($settingsnav, $context) {
    global $PAGE;

    if (!$PAGE->course || $PAGE->course->id <= 1) {
        return;
    }
    if (!has_capability('local/sepe:manage', context_system::instance())) {
        return;
    }
    $courseadmin = $settingsnav->find('courseadmin', navigation_node::TYPE_COURSE);
    if (!$courseadmin) {
        return;
    }
    $url = new moodle_url('/local/sepe/actions.php', ['courseid' => $PAGE->course->id]);
    $courseadmin->add(
        get_string('manageactions', 'local_sepe'),
        $url,
        navigation_node::TYPE_SETTING,
        null,
        'local_sepe_actions'
    );
}
