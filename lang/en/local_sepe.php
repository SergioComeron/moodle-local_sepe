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
 * English strings for local_sepe.
 *
 * @package   local_sepe
 * @copyright 2026
 * @license   http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['pluginname'] = 'SEPE teleformación connector';
$string['privacy:metadata:local_sepe_user'] = 'SEPE identity fields that Moodle core does not store.';
$string['privacy:metadata:local_sepe_user:userid'] = 'The Moodle user.';
$string['privacy:metadata:local_sepe_user:documenttype'] = 'SEPE document type.';
$string['privacy:metadata:local_sepe_user:documentnumber'] = 'Document number without letter.';
$string['privacy:metadata:local_sepe_user:documentletter'] = 'NIF letter.';
$string['privacy:metadata:local_sepe_user:keycompetences'] = 'Key competences indicator.';
$string['sepe:manage'] = 'Manage the SEPE connector';
$string['settingsheading'] = 'SEPE tracking (Anexo V)';
$string['settingsinfo'] = 'The Public Employment Service (SEPE) calls this campus over HTTPS. This plugin is a technical connector, not an accreditation.';
$string['sepeusername'] = 'WS-Security username';
$string['sepeusername_desc'] = 'The SEPE client sends this UsernameToken. Keep it as SEPE unless the kit says otherwise.';
$string['sepepassword'] = 'WS-Security password (PasswordText)';
$string['sepepassword_desc'] = 'Shared secret. Never commit a real password. Transport must be HTTPS in production.';
$string['soapurl'] = 'Tracking URL (soap:address)';
$string['soapurl_desc'] = 'Public HTTPS URL of local/sepe/ws/service.php. Copy it into URL_SEGUIMIENTO and into the WSDL address.';
$string['centerheading'] = 'Training centre';
$string['origencentro'] = 'ORIGEN_CENTRO (2 chars)';
$string['codigocentro'] = 'CODIGO_CENTRO (16 chars)';
$string['nombrecentro'] = 'Centre name';
$string['urlplataforma'] = 'URL_PLATAFORMA';
$string['urlseguimiento'] = 'URL_SEGUIMIENTO';
$string['telefono'] = 'Phone';
$string['email'] = 'Email';
$string['manageactions'] = 'SEPE training actions';
$string['manageusers'] = 'SEPE participant documents';
$string['actionsheading'] = 'Training actions';
$string['addaction'] = 'Add action';
$string['editaction'] = 'Edit action';
$string['deleteaction'] = 'Delete action';
$string['origenaccion'] = 'ORIGEN_ACCION';
$string['codigoaccion'] = 'CODIGO_ACCION';
$string['linkedcourse'] = 'Moodle course id';
$string['linkedcourse_help'] = 'Numeric course id. 0 = not linked. When set, obtenerAccion merges enrolments, completion, grades and logs.';
$string['nocourse'] = 'No course linked';
$string['situation'] = 'SITUACION';
$string['duration'] = 'Duration (hours)';
$string['startdate'] = 'Start date (dd/mm/yyyy)';
$string['enddate'] = 'End date (dd/mm/yyyy)';
$string['fullitinerary'] = 'Complete itinerary (SI/NO)';
$string['financingtype'] = 'Funding type';
$string['attendees'] = 'Number of attendees';
$string['actionname'] = 'Action name';
$string['generalinfo'] = 'General information';
$string['schedule'] = 'Schedule';
$string['requirements'] = 'Requirements';
$string['contact'] = 'Action contact';
$string['specialtyorigin'] = 'Specialty origin';
$string['professionalarea'] = 'Professional area';
$string['specialtycode'] = 'Specialty code';
$string['noactions'] = 'There are no SEPE actions yet. Create one here or wait for crearAccion from SEPE.';
$string['confirmdelete'] = 'Delete this training action?';
$string['documenttype'] = 'Document type';
$string['documentnumber'] = 'Document number (10)';
$string['documentletter'] = 'NIF letter';
$string['keycompetences'] = 'Key competences indicator';
$string['nousers'] = 'No mapped participants yet.';
$string['edituser'] = 'SEPE document for {$a}';
$string['disclaimer'] = 'Not an official SEPE plugin: it does not accredit or register the centre and does not replace IAE registration. Accreditation and regulatory compliance remain the centre\'s responsibility.';
$string['endpointready'] = 'SOAP endpoint';
$string['wsdlready'] = 'Served WSDL';
