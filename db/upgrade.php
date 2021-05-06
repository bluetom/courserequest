<?php
// This file is part of Moodle - http://moodle.org/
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
// along with Moodle.  If not, see <http://www.gnu.org/licenses/>.

/**
 * Local plugin "courserequest" - Upgrade plugin tasks
 *
 * @package    local_courserequest
 * @copyright  2021 Thomas Niedermaier, Medical University of Vienna <thomas.niedermaier@meduniwien.ac.at>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

/**
 * Upgrade steps for this plugin
 * @param int $oldversion the version we are upgrading from
 * @return boolean
 */
function xmldb_local_courserequest_upgrade($oldversion) {
    global $DB;

    $dbman = $DB->get_manager();

    // Add field actiontaken to table courserequest.
    if ($oldversion < 2021050600) {

        // Define field actiontaken to be added to courserequest.
        $table = new xmldb_table('courserequest');
        $field = new xmldb_field('actiontaken', XMLDB_TYPE_CHAR, '10', null, false, null, null, 'timestamp');

        // Conditionally launch add field submissiontypetext.
        if (!$dbman->field_exists($table, $field)) {
            $dbman->add_field($table, $field);
        }
        // Remember upgrade savepoint.
        upgrade_plugin_savepoint(true, 2021050600, 'local', 'courserequest');
    }

    return true;
}
