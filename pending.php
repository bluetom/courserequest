<?php

///////////////////////////////////////////////////////////////////////////
//                                                                       //
// NOTICE OF COPYRIGHT                                                   //
//                                                                       //
// Moodle - Modular Object-Oriented Dynamic Learning Environment         //
//          http://moodle.org                                            //
//                                                                       //
// Copyright (C) 1999 onwards Martin Dougiamas  http://dougiamas.com     //
//                                                                       //
// This program is free software; you can redistribute it and/or modify  //
// it under the terms of the GNU General Public License as published by  //
// the Free Software Foundation; either version 2 of the License, or     //
// (at your option) any later version.                                   //
//                                                                       //
// This program is distributed in the hope that it will be useful,       //
// but WITHOUT ANY WARRANTY; without even the implied warranty of        //
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the         //
// GNU General Public License for more details:                          //
//                                                                       //
//          http://www.gnu.org/copyleft/gpl.html                         //
//                                                                       //
///////////////////////////////////////////////////////////////////////////

/**
 * Allow the administrator to look through a list of course requests and approve or reject them.
 *
 * @package    local_courserequest
 * @copyright  2021 Thomas Niedermaier, Medical University of Vienna <thomas.niedermaier@meduniwien.ac.at>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

require_once(__DIR__ . '/../../config.php');
require_once($CFG->libdir . '/adminlib.php');
require_once($CFG->dirroot . '/course/lib.php');
require_once($CFG->dirroot . '/course/request_form.php');

$approve = optional_param('approve', 0, PARAM_INT);
$reject = optional_param('reject', 0, PARAM_INT);
$duplicate = optional_param('duplicate', 0, PARAM_INT);

$baseurl = $CFG->wwwroot . '/local/courserequest/pending.php';
$context = context_system::instance();

require_login(null, false);

if (!has_capability('moodle/site:approvecourse', $context)) {
    die("not allowed");
}

$PAGE->set_context($context);
$PAGE->set_url(new moodle_url('/local/courserequest/pending.php'));
$PAGE->set_pagelayout('mydashboard');
$PAGE->set_title(get_string('coursespending'));
$PAGE->set_heading(get_string('coursespending'));

// Process approval of a course.
if (!empty($approve) and confirm_sesskey()) {
    // Load the request.
    $course = new course_request($approve);
    $courserequestid = $DB->get_field('course_request', 'courserequestid', array('id' => $course->id));
    $courseid = $course->approve();

    if ($courseid !== false) {
        // Get import-values of courserequest and create medcampus-enrol instance in course if needed.
        $courserequest = $DB->get_record('courserequest', array('id' => $courserequestid),
            'importstudents, importgroups, lvnumber');
        if ($courserequest && $courserequest->importstudents) {
            $moduleinfo = new stdClass();
            $moduleinfo->modulename = 'medcampusenrol';
            $moduleinfo->section = 4;
            $moduleinfo->course = $courseid;
            $moduleinfo->visible = false;
            $moduleinfo->name = $courserequest->lvnumber ? $courserequest->lvnumber : 'MedCampus Enrol';
            $moduleinfo->lvtext = "Import MedCampus";
            $moduleinfo->lvid = 0;
            $moduleinfo->introeditor['text'] = "";
            $moduleinfo->introeditor['format'] = 1;
            $moduleinfo->introeditor['itemid'] = 0;
            $moduleinfo->importgroups = $courserequest->importgroups;
            $moduleinfo->groupname = '*';
            $result = create_module($moduleinfo);
            $section = $DB->get_record('course_sections', array('course' => $courseid, 'section' => 4));
            $data = new stdClass();
            $data->name = "Studierenden-Import";
            $data->visible = false;
            course_update_section($courseid, $section, $data);
        }
        $result = $DB->set_field('courserequest', 'actiontaken',
            get_string('approve'), array('id' => $courserequestid));
        if (has_capability('moodle/course:update', context_course::instance($courseid))) {
            $returnurl = $baseurl."?sesskey=".sesskey();
            redirect(new moodle_url('/course/edit.php',
                ['id' => $courseid, 'returnto' => 'url', 'returnurl' => $returnurl, 'sesskey' => sesskey()]));
        } else {
            redirect(new moodle_url('/course/view.php', ['id' => $courseid, 'sesskey' => sesskey()]));
        }
    } else {
        print_error('courseapprovedfailed');
    }
}

// Process rejection of a course.
if (!empty($reject)) {
    // Load the request.
    $course = new course_request($reject);

    // Prepare the form.
    $rejectform = new reject_request_form($baseurl);
    $default = new stdClass();
    $default->reject = $course->id;
    $rejectform->set_data($default);

    // Standard form processing if statement.
    if ($rejectform->is_cancelled()){
        redirect($baseurl);

    } else if ($data = $rejectform->get_data()) {

        $courserequestid = $DB->get_field('course_request', 'courserequestid', array('id' => $course->id));

        // Reject the request
        $course->reject($data->rejectnotice);

        $result = $DB->set_field('courserequest', 'actiontaken',
            get_string('reject'), array('id' => $courserequestid));

        // Redirect back to the course listing.
        redirect($baseurl, get_string('courserejected'));
    }

// Display the form for giving a reason for rejecting the request.
    echo $OUTPUT->header($rejectform->focus());
    $rejectform->display();
    echo $OUTPUT->footer();
    exit;
}

// Process duplicate: Goto course duplicate page.
if (!empty($duplicate)) {
    // Get the course name to duplicate for.
    $record = $DB->get_record('course_request', array('id' => $duplicate), 'fullname, courserequestid');

    $result = $DB->set_field('courserequest', 'actiontaken',
        get_string('duplicate'), array('id' => $record->courserequestid));

    $courserequest = new course_request($duplicate);
    $touser = $DB->get_record('user', array('id' => $courserequest->properties->requester), '*', MUST_EXIST);
    $eventdata = new \core\message\message();
    $eventdata->courseid          = SITEID;
    $eventdata->component         = 'moodle';
    $eventdata->name              = 'courserequestrejected';
    $eventdata->userfrom          = $USER;
    $eventdata->userto            = $touser;
    $eventdata->subject           = get_string('rejectduplicatesubject', 'local_courserequest');
    $eventdata->fullmessage       = get_string('rejectduplicatemessage', 'local_courserequest');
    $eventdata->fullmessageformat = FORMAT_PLAIN;
    $eventdata->fullmessagehtml   = '';
    $eventdata->smallmessage      = '';
    $eventdata->notification      = 1;
    message_send($eventdata);
    $courserequest->delete();

    // Redirect to course duplicate.
    redirect(new moodle_url('/course/search.php', ['q' => $record->fullname, 'sesskey' => sesskey()]));

}

// Print a list of all the pending requests.
echo $OUTPUT->header();

$pending = $DB->get_records('course_request', null,'id DESC');
if (empty($pending)) {
    echo $OUTPUT->heading(get_string('nopendingcourses'));
} else {
    $role = $DB->get_record('role', array('id' => $CFG->creatornewroleid), '*', MUST_EXIST);
    echo $OUTPUT->notification(get_string('courserequestwarning', 'core', role_get_name($role)), 'notifyproblem');

// Build a table of all the requests.
    $table = new html_table();
    $table->attributes['class'] = 'pendingcourserequests generaltable';
    $table->align = array(
        'center',
        'center',
        'center',
        'center',
        'center',
        'center',
        'center',
        'center',
        'center',
        'center'
    );
    $table->head = array(
        get_string('shortnamecourse'),
        get_string('fullnamecourse'),
        get_string('requestedby'),
        get_string('summary'),
        get_string('requestreason'),
        get_string('category'),
        get_string('tableheaderlvnumber', 'local_courserequest'),
        get_string('tableheaderduplicate', 'local_courserequest'),
        get_string('tableheaderimport', 'local_courserequest'),
        get_string('action'),
    );

    foreach ($pending as $course) {
        $course = new course_request($course);
        $courserequestid = $DB->get_field('course_request', 'courserequestid', array('id' => $course->id));
        $courserequest = $DB->get_record('courserequest', array('id' => $courserequestid));

        // Check here for shortname collisions and warn about them.
        $course->check_shortname_collision();

        if (!$course->can_approve()) {
            continue;
        }
        $category = $course->get_category();

        $row = array();
        $row[] = format_string($course->shortname);
        $row[] = format_string($course->fullname);
        $row[] = fullname($course->get_requester());
        $row[] = format_text($course->summary, $course->summaryformat);
        $row[] = format_text($course->reason);
        $row[] = $category->get_formatted_name();
        if ($courserequest) {
            $row[] = format_string($courserequest->lvnumber);
            $duplicatestr = $courserequest->duplicate ? get_string('yes') : get_string('no');
            $duplicationsemesterstr = $courserequest->duplicationsemester ? $courserequest->duplicationsemester : "-";
            $row[] = format_string(strtoupper($duplicatestr)." / ".$duplicationsemesterstr);
            $importstudentsstr = $courserequest->importstudents ? get_string('yes') : get_string('no');
            $importgroupsstr = $courserequest->importgroups ? get_string('yes') : get_string('no');
            $row[] = format_string(strtoupper($importstudentsstr)." / ".strtoupper($importgroupsstr));
        } else {
            $row[] = "---";
            $row[] = "---";
            $row[] = "---";
        }
        $actionlinklist = html_writer::link(new moodle_url($baseurl, array('approve' => $course->id,
            'sesskey' => sesskey())), get_string('approve'),
                array('class' => 'btn btn-primary'))." ".
            html_writer::link(new moodle_url($baseurl, array('reject' => $course->id,
                'sesskey' => sesskey())), get_string('reject'),
                array('class' => 'btn btn-secondary'));
        if ($courserequest && $courserequest->duplicate) {
            $actionlinklist .= " ".html_writer::link(new moodle_url($baseurl, array('duplicate' => $course->id,
                'sesskey' => sesskey())), get_string('duplicate'),
                array('class' => 'btn btn-secondary'));
        }
        $row[] = $actionlinklist;
        // Add the row to the table.
        $table->data[] = $row;
    }

// Display the table.
    echo html_writer::table($table);

// Message about name collisions, if necessary.
    if (!empty($collision)) {
        print_string('shortnamecollisionwarning');
    }
}

// Finish off the page.
echo $OUTPUT->single_button($CFG->wwwroot . '/local/courserequest/courserequests.php',
    get_string('tocourserequests', 'local_courserequest'));
echo $OUTPUT->footer();
