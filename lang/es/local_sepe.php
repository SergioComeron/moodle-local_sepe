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
 * Cadenas en español para local_sepe.
 *
 * @package   local_sepe
 * @copyright 2026
 * @license   http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['pluginname'] = 'Conector SEPE de teleformación';
$string['privacy:metadata:local_sepe_user'] = 'Campos de identidad SEPE que el núcleo de Moodle no guarda.';
$string['privacy:metadata:local_sepe_user:userid'] = 'El usuario de Moodle.';
$string['privacy:metadata:local_sepe_user:documenttype'] = 'Tipo de documento SEPE.';
$string['privacy:metadata:local_sepe_user:documentnumber'] = 'Número de documento sin letra.';
$string['privacy:metadata:local_sepe_user:documentletter'] = 'Letra del NIF.';
$string['privacy:metadata:local_sepe_user:keycompetences'] = 'Indicador de competencias clave.';
$string['sepe:manage'] = 'Gestionar el conector SEPE';
$string['settingsheading'] = 'Seguimiento SEPE (Anexo V)';
$string['settingsinfo'] = 'El SEPE llama a este campus por HTTPS. Este plugin es un conector técnico, no una acreditación.';
$string['sepeusername'] = 'Usuario WS-Security';
$string['sepeusername_desc'] = 'El cliente SEPE envía este UsernameToken. Dejar en SEPE salvo que el kit indique otra cosa.';
$string['sepepassword'] = 'Contraseña WS-Security (PasswordText)';
$string['sepepassword_desc'] = 'Secreto compartido. Nunca lo subas al repositorio. En producción el canal debe ser HTTPS.';
$string['soapurl'] = 'URL de seguimiento (soap:address)';
$string['soapurl_desc'] = 'URL HTTPS pública de local/sepe/ws/service.php. Cópiala en URL_SEGUIMIENTO y en la dirección del WSDL.';
$string['centerheading'] = 'Centro de formación';
$string['origencentro'] = 'ORIGEN_CENTRO (2 caracteres)';
$string['codigocentro'] = 'CODIGO_CENTRO (16 caracteres)';
$string['nombrecentro'] = 'Nombre del centro';
$string['urlplataforma'] = 'URL_PLATAFORMA';
$string['urlseguimiento'] = 'URL_SEGUIMIENTO';
$string['telefono'] = 'Teléfono';
$string['email'] = 'Correo';
$string['manageactions'] = 'Acciones formativas SEPE';
$string['manageusers'] = 'Documentos de participantes SEPE';
$string['actionsheading'] = 'Acciones formativas';
$string['addaction'] = 'Añadir acción';
$string['editaction'] = 'Editar acción';
$string['deleteaction'] = 'Eliminar acción';
$string['origenaccion'] = 'ORIGEN_ACCION';
$string['codigoaccion'] = 'CODIGO_ACCION';
$string['linkedcourse'] = 'ID de curso Moodle';
$string['linkedcourse_help'] = 'ID numérico del curso (Administración del curso). 0 = sin vincular. Si hay curso, obtenerAccion mezcla matrículas, completion, notas y logs.';
$string['nocourse'] = 'Sin curso vinculado';
$string['situation'] = 'SITUACION';
$string['duration'] = 'Duración (horas)';
$string['startdate'] = 'Fecha de inicio (dd/mm/aaaa)';
$string['enddate'] = 'Fecha de fin (dd/mm/aaaa)';
$string['fullitinerary'] = 'Itinerario completo (SI/NO)';
$string['financingtype'] = 'Tipo de financiación';
$string['attendees'] = 'Número de asistentes';
$string['actionname'] = 'Denominación de la acción';
$string['generalinfo'] = 'Información general';
$string['schedule'] = 'Horarios';
$string['requirements'] = 'Requisitos';
$string['contact'] = 'Contacto de la acción';
$string['specialtyorigin'] = 'Origen de especialidad';
$string['professionalarea'] = 'Área profesional';
$string['specialtycode'] = 'Código de especialidad';
$string['noactions'] = 'Todavía no hay acciones SEPE. Crea una aquí o espera un crearAccion del SEPE.';
$string['confirmdelete'] = '¿Eliminar esta acción formativa?';
$string['documenttype'] = 'Tipo de documento';
$string['documentnumber'] = 'Número de documento (10)';
$string['documentletter'] = 'Letra del NIF';
$string['keycompetences'] = 'Indicador de competencias clave';
$string['nousers'] = 'Aún no hay participantes mapeados.';
$string['edituser'] = 'Documento SEPE de {$a}';
$string['disclaimer'] = 'No es un plugin oficial del SEPE: no acredita ni inscribe el centro y no sustituye el IAE. La acreditación y el cumplimiento normativo siguen siendo responsabilidad del centro.';
$string['endpointready'] = 'Endpoint SOAP';
$string['wsdlready'] = 'WSDL servido';
