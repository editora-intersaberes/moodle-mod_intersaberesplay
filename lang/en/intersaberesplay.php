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
 * Language strings for the Intersaberes Play module (English).
 *
 * @package    mod_intersaberesplay
 * @copyright  2026 Editora Intersaberes
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['backtosettings'] = 'Back to plugin settings';
$string['catalogempty'] = 'No courses or disciplines were returned. Check the token and the content available in Intersaberes Play.';
$string['cataloginstruction'] = 'Click the button to refresh the lists from Intersaberes Play. After the first successful search, the course and discipline fields remain visible while the lists are available in your session. When editing an activity, saved selections are kept if you do not refresh the lists.';
$string['catalogloaded'] = 'Courses and disciplines loaded.';
$string['catalogloading'] = 'Loading courses and disciplines…';
$string['catalogrequestfailed'] = 'Could not update the catalog. Check the integration token and try again.';
$string['catalogselectionrequired'] = 'Load the courses and disciplines from Intersaberes Play and select both options before saving.';
$string['curso'] = 'Course';
$string['democonfirmation'] = 'The data will only be sent when you confirm registration.';
$string['demodisclosure'] = 'Registering a demo institution sends the Moodle site name and URL, and its configured support name and email, to Intersaberes Play.';
$string['demointro'] = 'Register a demo institution to obtain an integration token. The free demo includes one course with two disciplines for one month. After it expires, the lessons are no longer available. Using Intersaberes Play beyond the demo requires a paid contract or licence.';
$string['demoregistered'] = 'The demo institution was registered. Courses and disciplines can now be loaded when configuring an activity.';
$string['demoregistrationfailed'] = 'Could not register the demo institution. Check the connection and try again.';
$string['demotitle'] = 'Register a demo institution';
$string['description'] = 'Description';
$string['disciplina'] = 'Discipline';
$string['eventcoursemodulecreated'] = 'Course module created';
$string['eventcoursemoduledeleted'] = 'Course module deleted';
$string['eventcoursemoduleupdated'] = 'Course module updated';
$string['eventcoursemoduleviewed'] = 'Course module viewed';
$string['externalid'] = 'External ID';
$string['gradeupdatefailed'] = 'Could not update the Intersaberes Play grade items. Check whether the grade items are locked and try again.';
$string['institutionmanagement'] = 'Intersaberes Play integration';
$string['institutionmanagementdesc'] = 'Manage demo registration and check the integration status.';
$string['institutionmanagementlink'] = 'Open integration page';
$string['integrationready'] = 'Integration token configured';
$string['integrationreadydesc'] = 'The existing token will be retained. When configuring an activity, load the available courses and disciplines from Intersaberes Play.';
$string['intersaberesplay:addinstance'] = 'Add a new Intersaberes Play activity';
$string['intersaberesplay:view'] = 'View Intersaberes Play activity';
$string['intersaberesplayname'] = 'Play';
$string['invalidlaunchresponse'] = 'The Intersaberes Play service returned an invalid player URL.';
$string['launchrequestfailed'] = 'Could not connect to the Intersaberes Play service. Please try again later.';
$string['loadcatalog'] = 'Load courses and disciplines from Intersaberes Play';
$string['modulename'] = 'Intersaberes Play';
$string['modulename_help'] = 'Intersaberes Play allows the integration of educational content from Editora Intersaberes directly into Moodle.

Features:

* Access to digital content.

* Integration with courses.

* Grade recording.

* Monitoring of student activities.';
$string['modulename_link'] = 'mod/intersaberesplay/view';
$string['modulenameplural'] = 'Intersaberes Play';
$string['name'] = 'Activity Name';
$string['openplayer'] = 'Open Intersaberes Play in a new tab';
$string['pluginadministration'] = 'Intersaberes Play Administration';
$string['pluginname'] = 'Intersaberes Play';
$string['privacy:metadata'] = 'The plugin sends personal data to Intersaberes Play to create or update the learner and launch content.';
$string['privacy:metadata:play'] = 'Data sent over HTTPS to Intersaberes Play to create or update the learner and generate content access.';
$string['privacy:metadata:play:activity_id'] = 'The Moodle activity identifier.';
$string['privacy:metadata:play:course_id'] = 'The Moodle course identifier.';
$string['privacy:metadata:play:email'] = 'The learner email address, used to create or update their Intersaberes Play account.';
$string['privacy:metadata:play:id_curso_instituicao'] = 'Institutional course ID used when listing disciplines.';
$string['privacy:metadata:play:id_curso_instituicao_listagem'] = 'Institutional course ID sent when listing disciplines.';
$string['privacy:metadata:play:id_disciplina_instituicao'] = 'Institutional discipline ID sent when launching content.';
$string['privacy:metadata:play:name'] = 'The learner full name, used to create or update their Intersaberes Play account.';
$string['privacy:metadata:play:response_format'] = 'The requested format for the API response.';
$string['privacy:metadata:play:site'] = 'The Moodle site name, sent only when registering the demo institution.';
$string['privacy:metadata:play:site_url'] = 'The Moodle site URL, sent when launching content and registering the demo institution.';
$string['privacy:metadata:play:support_email'] = 'The Moodle support email, sent only when registering the demo institution.';
$string['privacy:metadata:play:support_name'] = 'The Moodle support contact name, sent only when registering the demo institution.';
$string['privacy:metadata:play:token'] = 'The integration token configured by the site administrator.';
$string['privacy:metadata:play:user_id'] = 'The numeric Moodle account identifier, used by the service to recognize the learner.';
$string['refreshcatalog'] = 'Refresh courses and disciplines';
$string['registerdemo'] = 'Register demo institution and send the data listed above';
$string['savedselection'] = 'Previously selected ID: {$a}';
$string['select'] = 'Select...';
$string['targetblank'] = 'Open in New Tab';
$string['targetblank_label'] = 'Open the content in a new browser window or tab.';
$string['token'] = 'Plugin Token - Intersaberes';
$string['token_desc'] = 'Enter the integration token or register a demo institution on the integration page.';
$string['tokenalreadyconfigured'] = 'An integration token is already configured and will not be replaced.';
$string['tokenrequired'] = 'No integration token is configured. Ask the site administrator to enter a token or register a demo institution in the Intersaberes Play settings.';
