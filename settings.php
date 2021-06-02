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
 * Local plugin "courserequest" - Language pack
 *
 * @package    local_courserequest
 * @copyright  2021 Thomas Niedermaier, Medical University of Vienna <thomas.niedermaier@meduniwien.ac.at>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

if ($hassiteconfig) {
    // Add new category to site admin navigation tree.
    $ADMIN->add('courses', new admin_category('local_courserequest',
            get_string('pluginname', 'local_courserequest', null, true)));

    $page = new admin_externalpage('local_courserequest_pending',
        get_string('pending', 'local_courserequest', null, true),
        new moodle_url('/local/courserequest/pending.php'),
        'moodle/site:config');

    // Add pending course request page to navigation category.
    $ADMIN->add('local_courserequest', $page);

}
