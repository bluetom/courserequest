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
 * Allows a user to request a course be created for them.
 *
 * @package    local_courserequest
 * @copyright  2021 Thomas Niedermaier, Medical University of Vienna <thomas.niedermaier@meduniwien.ac.at>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

require_once(__DIR__ . '/../../config.php');
require_once($CFG->dirroot . '/course/lib.php');
require_once($CFG->dirroot . '/course/request_form.php');

// Where we came from. Used in a number of redirects.
$url = new moodle_url('/local/courserequest/request.php');
$return = optional_param('return', null, PARAM_ALPHANUMEXT);
$categoryid = optional_param('category', null, PARAM_INT);
if ($return === 'management') {
    $url->param('return', $return);
    $returnurl = new moodle_url('/course/management.php', array('categoryid' => $CFG->defaultrequestcategory));
} else {
    $returnurl = new moodle_url('/my');
}

$PAGE->set_url($url);
$PAGE->set_pagelayout('mydashboard');

// Check permissions.
require_login(null, false);
if (isguestuser()) {
    print_error('guestsarenotallowed', '', $returnurl);
}
if (empty($CFG->enablecourserequests)) {
    print_error('courserequestdisabled', '', $returnurl);
}

if ($CFG->lockrequestcategory) {
    // Course request category is locked, user will always request in the default request category.
    $categoryid = null;
} else if (!$categoryid) {
    // Category selection is enabled but category is not specified.
    // Find a category where user has capability to request courses (preferably the default category).
    $list = core_course_category::make_categories_list('moodle/course:request');
    $categoryid = array_key_exists($CFG->defaultrequestcategory, $list) ? $CFG->defaultrequestcategory : key($list);
}

$context = \context_system::instance();
$PAGE->set_context($context);
require_capability('moodle/course:request', $context);

// Set up the form.
$data = $categoryid ? (object)['category' => $categoryid] : null;
$data = course_request::prepare($data);
$requestform = new \local_courserequest\courserequest_request_form($url);
$requestform->set_data($data);

$PAGE->set_title(get_string('courserequest'));
$PAGE->set_heading(get_string('courserequest'));

// Standard form processing if statement.
if ($requestform->is_cancelled()){
    redirect($returnurl);

} else if ($data = $requestform->get_data()) {

    $data->requester = $USER->id;
    // Setting the default category if none set.
    if (empty($data->category) || !empty($CFG->lockrequestcategory)) {
        $data->category = $CFG->defaultrequestcategory;
    }
    // Summary is a required field so copy the text over.
    $data->summary       = $data->summary_editor['text'];
    $data->summaryformat = $data->summary_editor['format'];

    $data->id = $DB->insert_record('course_request', $data);

    $a = new stdClass;
    $a->user = fullname($USER);
    $link = "$CFG->wwwroot/local/courserequest/pending.php";
    $subject = get_string('courserequest');
    $messagehtml = get_string('courserequestnotifyemail', 'local_courserequest', $a). $link;
    $touser = $DB->get_record('user', array('id' => 2));

    $eventdata = new \core\message\message();
    $eventdata->courseid          = SITEID;
    $eventdata->component         = 'moodle';
    $eventdata->name              = 'courserequested';
    $eventdata->userfrom          = $USER;
    $eventdata->userto            = $touser;
    $eventdata->subject           = $subject;
    $eventdata->fullmessage       = '';
    $eventdata->fullmessageformat = FORMAT_HTML;
    $eventdata->fullmessagehtml   = $messagehtml;
    $eventdata->smallmessage      = '';
    $eventdata->notification      = 1;
    message_send($eventdata);

    // And redirect back to the course listing (management) or dashboard (user).
    notice(get_string('courserequestsuccess'), $returnurl);
}

echo $OUTPUT->header();
// Show intro.
echo $OUTPUT->render_from_template('local_courserequest/intro', null);
// Show the request form.
$requestform->display();
echo $OUTPUT->footer();
