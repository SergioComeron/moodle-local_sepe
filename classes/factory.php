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

namespace local_sepe;

// Direct URL access must die. The sniff sees one class and no side effects. Revisar: 2027-06-30.
defined('MOODLE_INTERNAL') || die(); // phpcs:ignore moodle.Files.MoodleInternal.MoodleInternalNotNeeded

use local_sepe\repository\moodle_accion_repository;
use local_sepe\repository\moodle_center_repository;
use Sepe\Auth\UsernameTokenAuthenticator;
use Sepe\Domain\Center;
use Sepe\Http\Application;
use Sepe\Service\ProveedorCentroHandler;
use Sepe\Soap\ResponseBuilder;
use Sepe\Soap\WsdlPublisher;

/**
 * Ensambla el endpoint SOAP cuando corre dentro de Moodle.
 *
 * @package   local_sepe
 * @copyright 2026
 * @license   http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
final class factory {
    /**
     * Build the SOAP application from plugin settings.
     *
     * @return Application
     */
    public static function soap_application(): Application {
        global $CFG;

        require_once(__DIR__ . '/../src/autoload.php');

        $www = rtrim((string) $CFG->wwwroot, '/');
        $defaultsoap = $www . '/local/sepe/ws/service.php';
        $address = (string) (get_config('local_sepe', 'soapaddress') ?: $defaultsoap);
        $username = (string) (get_config('local_sepe', 'sepeusername') ?: 'SEPE');
        $password = (string) get_config('local_sepe', 'sepepassword');
        if ($password === '') {
            throw new \moodle_exception('sepepassword', 'local_sepe');
        }

        $config = new \Sepe\Config(
            projectRoot: dirname(__DIR__),
            soapAddress: $address,
            httpHost: (string) parse_url($www, PHP_URL_HOST),
            httpPort: 443,
            username: $username,
            password: $password,
            sqlitePath: '',
            stubCenter: new Center('20', '9999999999000000', 'Centro', $www, $address, '600000000', 'centro@example.local'),
            wsdlPath: dirname(__DIR__) . '/wsdl/ProveedorCentroTFWS.wsdl',
        );
        $responses = new ResponseBuilder();

        return new Application(
            $config,
            new UsernameTokenAuthenticator($username, $password),
            new ProveedorCentroHandler(
                new moodle_center_repository(),
                new moodle_accion_repository(),
                $responses,
            ),
            $responses,
            new WsdlPublisher($config->wsdlPath, $address),
        );
    }
}
