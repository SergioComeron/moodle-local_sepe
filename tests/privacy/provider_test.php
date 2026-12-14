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
 * Privacy provider tests for local_sepe.
 *
 * @package   local_sepe
 * @copyright 2026
 * @license   http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @covers    \local_sepe\privacy\provider
 */

namespace local_sepe\privacy;

/**
 * Tests export and deletion of SEPE document rows.
 *
 * @package   local_sepe
 * @copyright 2026
 * @license   http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
final class provider_test extends \core_privacy\tests\provider_testcase {
    /**
     * The provider declares the local_sepe_user table.
     */
    public function test_get_metadata(): void {
        $collection = new \core_privacy\local\metadata\collection('local_sepe');
        $items = provider::get_metadata($collection)->get_collection();
        $this->assertCount(1, $items);
        $this->assertInstanceOf(\core_privacy\local\metadata\types\database_table::class, $items[0]);
        $this->assertEquals('local_sepe_user', $items[0]->get_name());
    }

    /**
     * Contexts, export and per-user deletion follow the document row.
     */
    public function test_export_and_delete_for_user(): void {
        global $DB;
        $this->resetAfterTest();

        $user = $this->getDataGenerator()->create_user();
        $other = $this->getDataGenerator()->create_user();
        $context = \context_system::instance();

        $this->assertEmpty(provider::get_contexts_for_userid($user->id)->get_contextids());

        $this->store_document($user->id, '12345678', 'Z');
        $this->store_document($other->id, '87654321', 'X');

        $contextids = array_map('intval', provider::get_contexts_for_userid($user->id)->get_contextids());
        $this->assertEquals([(int) $context->id], $contextids);

        $course = $this->getDataGenerator()->create_course();
        $courseusers = new \core_privacy\local\request\userlist(\context_course::instance($course->id), 'local_sepe');
        provider::get_users_in_context($courseusers);
        $this->assertEmpty($courseusers->get_userids());

        $userlist = new \core_privacy\local\request\userlist($context, 'local_sepe');
        provider::get_users_in_context($userlist);
        $found = array_map('intval', $userlist->get_userids());
        $this->assertEqualsCanonicalizing([(int) $user->id, (int) $other->id], $found);

        $approved = new \core_privacy\local\request\approved_contextlist(
            $user,
            'local_sepe',
            $contextids
        );
        provider::export_user_data($approved);
        $data = \core_privacy\local\request\writer::with_context($context)->get_data([
            get_string('pluginname', 'local_sepe'),
        ]);
        $this->assertEquals('12345678', $data->documentnumber);
        $this->assertEquals('Z', $data->documentletter);
        $this->assertEquals('D', $data->documenttype);

        provider::delete_data_for_user($approved);
        $this->assertFalse($DB->record_exists('local_sepe_user', ['userid' => $user->id]));
        $this->assertTrue($DB->record_exists('local_sepe_user', ['userid' => $other->id]));
    }

    /**
     * Bulk and context deletion only touch the system context.
     */
    public function test_delete_for_users_and_context(): void {
        global $DB;
        $this->resetAfterTest();

        $user = $this->getDataGenerator()->create_user();
        $other = $this->getDataGenerator()->create_user();
        $this->store_document($user->id, '12345678', 'Z');
        $this->store_document($other->id, '87654321', 'X');

        $course = $this->getDataGenerator()->create_course();
        provider::delete_data_for_all_users_in_context(\context_course::instance($course->id));
        $this->assertEquals(2, $DB->count_records('local_sepe_user'));

        $approved = new \core_privacy\local\request\approved_userlist(
            \context_system::instance(),
            'local_sepe',
            [$user->id]
        );
        provider::delete_data_for_users($approved);
        $this->assertFalse($DB->record_exists('local_sepe_user', ['userid' => $user->id]));
        $this->assertTrue($DB->record_exists('local_sepe_user', ['userid' => $other->id]));

        provider::delete_data_for_all_users_in_context(\context_system::instance());
        $this->assertEquals(0, $DB->count_records('local_sepe_user'));
    }

    /**
     * Insert one local_sepe_user row.
     *
     * @param int $userid Moodle user id.
     * @param string $number Document number.
     * @param string $letter NIF letter.
     */
    private function store_document(int $userid, string $number, string $letter): void {
        global $DB;
        $DB->insert_record('local_sepe_user', (object) [
            'userid' => $userid,
            'documenttype' => 'D',
            'documentnumber' => $number,
            'documentletter' => $letter,
            'keycompetences' => '00',
            'timemodified' => time(),
        ]);
    }
}
