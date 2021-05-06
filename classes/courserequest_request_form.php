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
 * The course request form
 *
 * It uses the standard core Moodle formslib. For more info about them, please
 * visit: http://docs.moodle.org/en/Development:lib/formslib.php
 *
 * @package    local_courserequest
 * @copyright  2021 Thomas Niedermaier, Medical University of Vienna <thomas.niedermaier@meduniwien.ac.at>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace local_courserequest;

use core_calendar\local\event\proxies\std_proxy;

defined('MOODLE_INTERNAL') || die();

// Global variable $CFG is always set, but with this little wrapper PHPStorm won't give wrong error messages!
if (isset($CFG)) {
    require_once($CFG->libdir . '/formslib.php');
}

/**
 * Course request form
 *
 * @package    local_courserequest
 * @copyright  2021 Thomas Niedermaier, Medical University of Vienna <thomas.niedermaier@meduniwien.ac.at>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class courserequest_request_form extends \course_request_form {

    /**
     * Defines forms elements
     */
    public function definition() {


        $mform = $this->_form;
        $data = &$this->_customdata;

        parent::definition();

        $lvnumberfield = $mform->createElement('text', 'lvnumber',
            get_string('lvnumber', 'local_courserequest'));
        $mform->insertElementBefore($lvnumberfield, 'category');
        $mform->setType('lvnumber', PARAM_TEXT);
        $mform->addHelpButton('lvnumber', 'lvnumber', 'local_courserequest');

        $duplicategroup = array();
        $duplicategroup[] =& $mform->createElement('advcheckbox', 'duplicate',
            get_string('duplicationsemester', 'local_courserequest'), null, null, array(0, 1));
        $duplicategroup[] =& $mform->createElement('text', 'duplicationsemester',
            null, array('size'=>'4'));
        $groupduplicate = $mform->createElement('group', 'groupduplicate',
            get_string('groupduplicate', 'local_courserequest'), $duplicategroup, null, false);
        $mform->insertElementBefore($groupduplicate, 'category');
        $mform->setType('duplicate', PARAM_INT);
        $mform->setType('duplicationsemester', PARAM_ALPHANUM);
        $mform->addHelpButton('groupduplicate', 'groupduplicate', 'local_courserequest');
        $mform->disabledIf('duplicationsemester', 'duplicate', 'notchecked');

        $importgroup = array();
        $importgroup[] =& $mform->createElement('advcheckbox', 'importstudents',
            get_string('importgroups', 'local_courserequest'), null, null, array(0, 1));
        $importgroup[] =& $mform->createElement('advcheckbox', 'importgroups',
            null, null, null, array(0, 1));
        $groupimport = $mform->createElement('group', 'groupimport',
            get_string('groupimport', 'local_courserequest'), $importgroup, null, false);
        $mform->insertElementBefore($groupimport, 'category');
        $mform->setType('importstudents', PARAM_INT);
        $mform->setType('importgroups', PARAM_INT);
        $mform->addHelpButton('groupimport', 'groupimport', 'local_courserequest');
        $mform->disabledIf('importgroups', 'importstudents', 'notchecked');

    }

    /**
     * Get text from form editor field confirmationtext
     *
     * @return object|null
     */
    public function get_data() {
        global $DB, $USER;

        if ($data = parent::get_data()) {
            $record = new \stdClass();
            if (isset($data->fullname)) {
                $record->fullname = $data->fullname;
            }
            if (isset($data->shortname)) {
                $record->shortname = $data->shortname;
            }
            if (isset($data->summary_editor)) {
                $record->summary = $data->summary_editor['text'];
                $record->summaryformat = $data->summary_editor['format'];
            }
            if (isset($data->category)) {
                $record->category = $data->category;
            }
            if (isset($data->reason)) {
                $record->reason = $data->reason;
            }
            $record->requester = $USER->id;
            if (isset($data->lvnumber)) {
                $record->lvnumber = $data->lvnumber;
            }
            if (isset($data->duplicate)) {
                $record->duplicate = $data->duplicate;
            }
            if (isset($data->duplicationsemester)) {
                $record->duplicationsemester = $data->duplicationsemester;
            }
            if (isset($data->importstudents)) {
                $record->importstudents = $data->importstudents;
            }
            if (isset($data->importgroups)) {
                $record->importgroups = $data->importgroups;
            }
            $record->timestamp = time();
            $id = $DB->insert_record('courserequest', $record);
            $data->courserequestid = $id;
        }
        return $data;
    }
}
