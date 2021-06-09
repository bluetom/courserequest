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

$string['pluginname'] = 'Course Request';
$string['pagetitle'] = 'Course Request';
$string['pageheading'] = 'Course Request';
$string['privacy:metadata'] = 'The courserequest plugin provides fixed addresses for moodle course modules.';
$string['lvnumber'] = 'LV-ID MedCampus';
$string['lvnumber_help'] = 'For example: 800.001 oder 654.010. You can insert here more than one ID if necessary.';
$string['groupduplicate'] = 'Duplicate?';
$string['groupduplicate_help'] = 'If you like to have duplicated a course of a former term please click this option.

The course of which semester shall be duplicated? Examples: \'SS20\' or \'WS21\'.
';
$string['duplicationsemester'] = 'Yes&nbsp;&nbsp;&nbsp; Semester:';
$string['groupimport'] = 'Import students?';
$string['groupimport_help'] = 'Shall we establish the import of students from MedCampus?

Shell we import the \'(Klein-)Gruppen\' from MedCampus as well?
';
$string['importgroups'] = 'Yes&nbsp;&nbsp;&nbsp; Groups as well:';
$string['courserequestnotifyemail'] = 'User {$a->user} requested a new course at ';
$string['tableheaderlvnumber'] = 'LV-ID';
$string['tableheaderduplicate'] = 'Duplicate/Semester';
$string['tableheaderimport'] = 'Import Students/Groups';
$string['nocourserequestfound'] = 'No extended course request data found.';
$string['courserequests'] = 'Course Requests Archive';
$string['backtopending'] = 'Back to pending Course Requests';
$string['tocourserequests'] = 'To Course Requests Archive';
$string['duplicate'] = 'Duplication';
$string['rejectduplicate'] = 'The course will be copied.';
$string['rejectduplicatemessage'] = 'The request was accepted and the course will be copied.';
$string['rejectduplicatesubject'] = 'Request to duplicate course';

$string['intro_intro'] = 'Please ask yourself following questions before you start to fill in this request form:';
$string['intro_line1q'] = 'Do you like us to create a new (empty) course or shall we copy an existing course?';
$string['intro_line1a'] = 'If you want a course duplicate please click the according option beneath. If you leave the semester field empty we will copy the youngest course.';
$string['intro_line2q'] = 'Is this Moodle course part of a seminar managed in MedCampus?';
$string['intro_line2a'] = 'This so, please fill in the MedCampus-ID of the seminar in the appropriate field beneath (i.e. \'800.000\').';
$string['intro_line3q'] = 'Do you like us to import the enrolled students from MedCampus in this new Moodle course?';
$string['intro_line3a'] = 'Then click on \'Import students\' and if you click at \'Groups as well\' we will import the Kleingruppen as well.';
$string['intro_notification'] = 'Notice: Fields with an exclamation mark has to be filled in.';
$string['messageprovider:courserequest_notification'] = 'Notification new course request';
$string['pending'] = 'Course requests';
