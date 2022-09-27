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
 * Allow the administrator to see all course requests ever been made when this plugin was active.
 *
 * @package    local_courserequest
 * @copyright  2021 Thomas Niedermaier, Medical University of Vienna <thomas.niedermaier@meduniwien.ac.at>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

require_once(__DIR__ . '/../../config.php');
require_once($CFG->libdir . '/adminlib.php');
require_once($CFG->dirroot . '/course/lib.php');
require_once($CFG->dirroot . '/course/request_form.php');

$all = optional_param("all", "", PARAM_TEXT);

$baseurl = $CFG->wwwroot . '/local/courserequest/courserequests.php';
$context = context_system::instance();

$PAGE->set_context($context);
$PAGE->set_url(new moodle_url('/local/courserequest/courserequests.php'));
$PAGE->set_pagelayout('mydashboard');
$PAGE->set_title(get_string('courserequests', 'local_courserequest'));
$PAGE->set_heading(get_string('courserequests', 'local_courserequest'));

echo $OUTPUT->header();

echo $OUTPUT->single_button($CFG->wwwroot . '/local/courserequest/pending.php',
    get_string('backtopending', 'local_courserequest'));

// Print a list of all course requests if param all is given.
if (!$all) {
    $courserequests = $DB->get_records('courserequest', null, 'id DESC', '*', 0, 12);
} else {
    $courserequests = $DB->get_records('courserequest', null, 'id DESC');
}


if (empty($courserequests)) {
    echo $OUTPUT->heading(get_string('nocourserequestfound', 'local_courserequest'));
} else {
    echo "&nbsp;";
    if (!$all) {
        $allurl = new moodle_url('/local/courserequest/courserequests.php', array("all" => "yes"));
        echo \html_writer::link($allurl, "Show all requests");
    } else {
        $lastrequestsurl = new moodle_url('/local/courserequest/courserequests.php');
        echo \html_writer::link($lastrequestsurl, "Show last 12 requests");
    }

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
        get_string('date'),
        get_string('action')
    );

    foreach ($courserequests as $courserequest) {

        if ($courserequest->category && (core_course_category::get($courserequest->category, IGNORE_MISSING))) {
            $category = core_course_category::get($courserequest->category, IGNORE_MISSING);
        } else if ($CFG->defaultrequestcategory &&
            (core_course_category::get($CFG->defaultrequestcategory, IGNORE_MISSING))) {
            $category = core_course_category::get($CFG->defaultrequestcategory, IGNORE_MISSING);
        } else {
            $category = core_course_category::get_default();
        }

        $row = array();
        $row[] = format_string($courserequest->shortname);
        $row[] = format_string($courserequest->fullname);
        $row[] = fullname($DB->get_record('user', array('id'=>$courserequest->requester)));
        $row[] = format_text($courserequest->summary, $courserequest->summaryformat);
        $row[] = format_text($courserequest->reason);
        $row[] = $category->get_formatted_name();
        $row[] = format_string($courserequest->lvnumber);
        $duplicatestr = $courserequest->duplicate ? get_string('yes') : get_string('no');
        $duplicationsemesterstr = $courserequest->duplicationsemester ? $courserequest->duplicationsemester : "-";
        $row[] = format_string(strtoupper($duplicatestr)." / ".$duplicationsemesterstr);
        $importstudentsstr = $courserequest->importstudents ? get_string('yes') : get_string('no');
        $importgroupsstr = $courserequest->importgroups ? get_string('yes') : get_string('no');
        $row[] = format_string(strtoupper($importstudentsstr)." / ".strtoupper($importgroupsstr));
        $row[] = userdate($courserequest->timestamp);
        $row[] = format_string($courserequest->actiontaken);

    // Add the row to the table.
        $table->data[] = $row;
    }

    // Display the table.
    echo html_writer::table($table);

}

// Finish off the page.
echo $OUTPUT->footer();
