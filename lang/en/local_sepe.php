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

$string['actionname'] = 'Action name';
$string['actionsheading'] = 'Training actions';
$string['addaction'] = 'Add action';
$string['attendees'] = 'Number of attendees';
$string['centerheading'] = 'Training centre';
$string['codigoaccion'] = 'CODIGO_ACCION';
$string['codigocentro'] = 'CODIGO_CENTRO (16 chars)';
$string['confirmdelete'] = 'Delete this training action?';
$string['contact'] = 'Action contact';
$string['deleteaction'] = 'Delete action';
$string['disclaimer'] = 'Not an official SEPE plugin: it does not accredit or register the centre and does not replace IAE registration. Accreditation and regulatory compliance remain the centre\'s responsibility.';
$string['documentletter'] = 'NIF letter';
$string['documentnumber'] = 'Document number (10)';
$string['documenttype'] = 'Document type';
$string['duration'] = 'Duration (hours)';
$string['editaction'] = 'Edit action';
$string['edituser'] = 'SEPE document for {$a}';
$string['email'] = 'Email';
$string['enddate'] = 'End date (dd/mm/yyyy)';
$string['endpointready'] = 'SOAP endpoint';
$string['financingtype'] = 'Funding type';
$string['fullitinerary'] = 'Complete itinerary (SI/NO)';
$string['generalinfo'] = 'General information';
$string['keycompetences'] = 'Key competences indicator';
$string['linkedcourse'] = 'Moodle course id';
$string['linkedcourse_help'] = 'Numeric course id. 0 = not linked. When set, obtenerAccion merges enrolments, completion, grades and logs.';
$string['manageactions'] = 'SEPE training actions';
$string['manageusers'] = 'SEPE participant documents';
$string['noactions'] = 'There are no SEPE actions yet. Create one here or wait for crearAccion from SEPE.';
$string['nocourse'] = 'No course linked';
$string['nombrecentro'] = 'Centre name';
$string['nousers'] = 'No mapped participants yet.';
$string['origenaccion'] = 'ORIGEN_ACCION';
$string['origencentro'] = 'ORIGEN_CENTRO (2 chars)';
$string['pluginname'] = 'SEPE teleformación connector';
$string['privacy:metadata:local_sepe_user'] = 'SEPE identity fields that Moodle core does not store.';
$string['privacy:metadata:local_sepe_user:documentletter'] = 'NIF letter.';
$string['privacy:metadata:local_sepe_user:documentnumber'] = 'Document number without letter.';
$string['privacy:metadata:local_sepe_user:documenttype'] = 'SEPE document type.';
$string['privacy:metadata:local_sepe_user:keycompetences'] = 'Key competences indicator.';
$string['privacy:metadata:local_sepe_user:userid'] = 'The Moodle user.';
$string['professionalarea'] = 'Professional area';
$string['requirements'] = 'Requirements';
$string['schedule'] = 'Schedule';
$string['sepe:manage'] = 'Manage the SEPE connector';
$string['sepepassword'] = 'WS-Security password (PasswordText)';
$string['sepepassword_desc'] = 'Shared secret. Never commit a real password. Transport must be HTTPS in production.';
$string['sepeusername'] = 'WS-Security username';
$string['sepeusername_desc'] = 'The SEPE client sends this UsernameToken. Keep it as SEPE unless the kit says otherwise.';
$string['settingsheading'] = 'SEPE tracking (Anexo V)';
$string['settingsinfo'] = 'The Public Employment Service (SEPE) calls this campus over HTTPS. This plugin is a technical connector, not an accreditation.';
$string['situation'] = 'SITUACION';
$string['soapurl'] = 'Tracking URL (soap:address)';
$string['soapurl_desc'] = 'Public HTTPS URL of local/sepe/ws/service.php. Copy it into URL_SEGUIMIENTO and into the WSDL address.';
$string['specialtycode'] = 'Specialty code';
$string['specialtyorigin'] = 'Specialty origin';
$string['startdate'] = 'Start date (dd/mm/yyyy)';
$string['telefono'] = 'Phone';
$string['urlplataforma'] = 'URL_PLATAFORMA';
$string['urlseguimiento'] = 'URL_SEGUIMIENTO';
$string['wsdlready'] = 'Served WSDL';
