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

namespace local_sepe\repository;

// Direct URL access must die. The sniff sees one class and no side effects. Revisar: 2027-06-30.
defined('MOODLE_INTERNAL') || die(); // phpcs:ignore moodle.Files.MoodleInternal.MoodleInternalNotNeeded

use Sepe\Domain\Center;
use Sepe\Repository\CenterRepositoryInterface;

/**
 * Centro SEPE almacenado en config del plugin.
 *
 * @package   local_sepe
 * @copyright 2026
 * @license   http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
final class moodle_center_repository implements CenterRepositoryInterface {
    /**
     * Read the centre stored in plugin config.
     *
     * @return Center|null
     */
    public function find(): ?Center {
        global $CFG;
        $www = !empty($CFG->wwwroot) ? rtrim($CFG->wwwroot, '/') : '';
        $soap = $www . '/local/sepe/ws/service.php';

        return new Center(
            origen: (string) (get_config('local_sepe', 'origen_centro') ?: '20'),
            codigo: (string) (get_config('local_sepe', 'codigo_centro') ?: '9999999999000000'),
            nombre: (string) (get_config('local_sepe', 'nombre_centro') ?: 'Centro Moodle'),
            urlPlataforma: (string) (get_config('local_sepe', 'url_plataforma') ?: $www),
            urlSeguimiento: (string) (get_config('local_sepe', 'url_seguimiento') ?: $soap),
            telefono: (string) (get_config('local_sepe', 'telefono') ?: '600000000'),
            email: (string) (get_config('local_sepe', 'email') ?: 'centro@example.local'),
        );
    }

    /**
     * Store the centre in plugin config.
     *
     * @param Center $center Centre payload.
     */
    public function save(Center $center): void {
        set_config('origen_centro', $center->origen, 'local_sepe');
        set_config('codigo_centro', $center->codigo, 'local_sepe');
        set_config('nombre_centro', $center->nombre, 'local_sepe');
        set_config('url_plataforma', $center->urlPlataforma, 'local_sepe');
        set_config('url_seguimiento', $center->urlSeguimiento, 'local_sepe');
        set_config('telefono', $center->telefono, 'local_sepe');
        set_config('email', $center->email, 'local_sepe');
    }
}
