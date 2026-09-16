<?php
// This file is part of Moodle - https://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.

/**
 * Endpoint SOAP 1.1 que el SEPE llama (sin login Moodle; UsernameToken).
 *
 * @package   local_sepe
 * @copyright 2026
 * @license   http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

$moodleroot = dirname(__DIR__, 3);
if (is_file($moodleroot . '/config.php') && is_file($moodleroot . '/lib/moodlelib.php')) {
    define('NO_MOODLE_COOKIES', true);
    require_once($moodleroot . '/config.php');
    $app = \local_sepe\factory::soap_application();
    $app->run();
    exit;
}

/** @var Sepe\Http\Application $app */
$app = require dirname(__DIR__) . '/src/bootstrap.php';
$app->run();
