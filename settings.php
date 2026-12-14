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
 * Admin settings for local_sepe.
 *
 * @package   local_sepe
 * @copyright 2026
 * @license   http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

if ($hassiteconfig) {
    $settings = new admin_settingpage('local_sepe', get_string('pluginname', 'local_sepe'));
    $ADMIN->add('localplugins', $settings);

    $settings->add(new admin_setting_heading(
        'local_sepe/info',
        get_string('settingsheading', 'local_sepe'),
        get_string('settingsinfo', 'local_sepe') . ' ' . get_string('disclaimer', 'local_sepe')
    ));

    $wwwroot = !empty($CFG->wwwroot) ? rtrim($CFG->wwwroot, '/') : '';
    $soapurl = $wwwroot . '/local/sepe/ws/service.php';
    $settings->add(new admin_setting_description(
        'local_sepe/soapurls',
        get_string('endpointready', 'local_sepe'),
        html_writer::tag('code', $soapurl) . ' — ' .
            html_writer::link($soapurl . '?wsdl', get_string('wsdlready', 'local_sepe'))
    ));

    $settings->add(new admin_setting_configtext(
        'local_sepe/sepeusername',
        get_string('sepeusername', 'local_sepe'),
        get_string('sepeusername_desc', 'local_sepe'),
        'SEPE',
        PARAM_RAW_TRIMMED
    ));
    $settings->add(new admin_setting_configpasswordunmask(
        'local_sepe/sepepassword',
        get_string('sepepassword', 'local_sepe'),
        get_string('sepepassword_desc', 'local_sepe'),
        ''
    ));
    $settings->add(new admin_setting_configtext(
        'local_sepe/soapaddress',
        get_string('soapurl', 'local_sepe'),
        get_string('soapurl_desc', 'local_sepe'),
        $soapurl,
        PARAM_URL
    ));

    $settings->add(new admin_setting_heading(
        'local_sepe/centerheading',
        get_string('centerheading', 'local_sepe'),
        ''
    ));
    $settings->add(new admin_setting_configtext(
        'local_sepe/origen_centro',
        get_string('origencentro', 'local_sepe'),
        '',
        '20',
        PARAM_ALPHANUM,
        2
    ));
    $settings->add(new admin_setting_configtext(
        'local_sepe/codigo_centro',
        get_string('codigocentro', 'local_sepe'),
        '',
        '9999999999000000',
        PARAM_RAW_TRIMMED,
        16
    ));
    $settings->add(new admin_setting_configtext(
        'local_sepe/nombre_centro',
        get_string('nombrecentro', 'local_sepe'),
        '',
        '',
        PARAM_TEXT,
        40
    ));
    $settings->add(new admin_setting_configtext(
        'local_sepe/url_plataforma',
        get_string('urlplataforma', 'local_sepe'),
        '',
        $wwwroot,
        PARAM_URL
    ));
    $settings->add(new admin_setting_configtext(
        'local_sepe/url_seguimiento',
        get_string('urlseguimiento', 'local_sepe'),
        '',
        $soapurl,
        PARAM_URL
    ));
    $settings->add(new admin_setting_configtext(
        'local_sepe/telefono',
        get_string('telefono', 'local_sepe'),
        '',
        '',
        PARAM_RAW_TRIMMED,
        15
    ));
    $settings->add(new admin_setting_configtext(
        'local_sepe/email',
        get_string('email', 'local_sepe'),
        '',
        '',
        PARAM_RAW_TRIMMED
    ));

    $ADMIN->add('localplugins', new admin_externalpage(
        'local_sepe_actions',
        get_string('manageactions', 'local_sepe'),
        new moodle_url('/local/sepe/actions.php'),
        'local/sepe:manage'
    ));
    $ADMIN->add('localplugins', new admin_externalpage(
        'local_sepe_users',
        get_string('manageusers', 'local_sepe'),
        new moodle_url('/local/sepe/users.php'),
        'local/sepe:manage'
    ));
}
