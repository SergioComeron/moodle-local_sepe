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
 * Privacy API for local_sepe.
 *
 * @package   local_sepe
 * @copyright 2026
 * @license   http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace local_sepe\privacy;

// Direct URL access must die. The sniff sees one class and no side effects. Revisar: 2027-06-30.
defined('MOODLE_INTERNAL') || die(); // phpcs:ignore moodle.Files.MoodleInternal.MoodleInternalNotNeeded

use core_privacy\local\metadata\collection;
use core_privacy\local\request\approved_contextlist;
use core_privacy\local\request\approved_userlist;
use core_privacy\local\request\contextlist;
use core_privacy\local\request\userlist;
use core_privacy\local\request\writer;

/**
 * Stores SEPE document fields linked to Moodle users.
 */
class provider implements
    \core_privacy\local\metadata\provider,
    \core_privacy\local\request\core_userlist_provider,
    \core_privacy\local\request\plugin\provider {
    /**
     * Describe the user data stored by the plugin.
     *
     * @param collection $collection Privacy metadata collection.
     * @return collection
     */
    public static function get_metadata(collection $collection): collection {
        $collection->add_database_table('local_sepe_user', [
            'userid' => 'privacy:metadata:local_sepe_user:userid',
            'documenttype' => 'privacy:metadata:local_sepe_user:documenttype',
            'documentnumber' => 'privacy:metadata:local_sepe_user:documentnumber',
            'documentletter' => 'privacy:metadata:local_sepe_user:documentletter',
            'keycompetences' => 'privacy:metadata:local_sepe_user:keycompetences',
        ], 'privacy:metadata:local_sepe_user');
        return $collection;
    }

    /**
     * List contexts that hold data for one user.
     *
     * @param int $userid Moodle user id.
     * @return contextlist
     */
    public static function get_contexts_for_userid(int $userid): contextlist {
        $contextlist = new contextlist();
        global $DB;
        if ($DB->record_exists('local_sepe_user', ['userid' => $userid])) {
            $contextlist->add_system_context();
        }
        return $contextlist;
    }

    /**
     * List users who have data in the context.
     *
     * @param userlist $userlist User list for one context.
     */
    public static function get_users_in_context(userlist $userlist): void {
        if ($userlist->get_context()->contextlevel != CONTEXT_SYSTEM) {
            return;
        }
        $userlist->add_from_sql('userid', 'SELECT userid FROM {local_sepe_user}', []);
    }

    /**
     * Export one user's SEPE document fields.
     *
     * @param approved_contextlist $contextlist Approved contexts for the user.
     */
    public static function export_user_data(approved_contextlist $contextlist): void {
        global $DB;
        $userid = $contextlist->get_user()->id;
        $record = $DB->get_record('local_sepe_user', ['userid' => $userid]);
        if (!$record) {
            return;
        }
        writer::with_context(\context_system::instance())->export_data(
            [get_string('pluginname', 'local_sepe')],
            (object) [
                'documenttype' => $record->documenttype,
                'documentnumber' => $record->documentnumber,
                'documentletter' => $record->documentletter,
                'keycompetences' => $record->keycompetences,
            ]
        );
    }

    /**
     * Delete every user's data in the context.
     *
     * @param \context $context Context being purged.
     */
    public static function delete_data_for_all_users_in_context(\context $context): void {
        global $DB;
        if ($context->contextlevel == CONTEXT_SYSTEM) {
            $DB->delete_records('local_sepe_user');
        }
    }

    /**
     * Delete one user's document row.
     *
     * @param approved_contextlist $contextlist Approved contexts for the user.
     */
    public static function delete_data_for_user(approved_contextlist $contextlist): void {
        global $DB;
        $DB->delete_records('local_sepe_user', ['userid' => $contextlist->get_user()->id]);
    }

    /**
     * Delete document rows for the listed users.
     *
     * @param approved_userlist $userlist Users approved for deletion.
     */
    public static function delete_data_for_users(approved_userlist $userlist): void {
        global $DB;
        $DB->delete_records_list('local_sepe_user', 'userid', $userlist->get_userids());
    }
}
