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
 * View an Intersaberes Play instance.
 *
 * @package    mod_intersaberesplay
 * @copyright  2026 Editora Intersaberes
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

require_once('../../config.php');
require_once('lib.php');
require_once('classes/event/course_module_viewed.php');

use mod_intersaberesplay\event\course_module_viewed;

$id = required_param('id', PARAM_INT); // Course module ID.

$cm = get_coursemodule_from_id('intersaberesplay', $id, 0, false, MUST_EXIST);
$course = $DB->get_record('course', ['id' => $cm->course], '*', MUST_EXIST);
$intersaberesplay = $DB->get_record('intersaberesplay', ['id' => $cm->instance], '*', MUST_EXIST);

require_login($course, true, $cm);

$context = context_module::instance($cm->id);

// Check capability.
require_capability('mod/intersaberesplay:view', $context);

// Page header.
$PAGE->set_url('/mod/intersaberesplay/view.php', ['id' => $cm->id]);
$PAGE->set_title($intersaberesplay->name);
$PAGE->set_heading($course->fullname);
// Log view event.
$event = course_module_viewed::create([
    'objectid' => $intersaberesplay->id,
    'context' => $context,
]);
$event->add_record_snapshot('course_modules', $cm);
$event->add_record_snapshot('course', $course);
$event->add_record_snapshot('intersaberesplay', $intersaberesplay);
$event->trigger();

(new completion_info($course))->set_module_viewed($cm);

$newwindow = !empty($intersaberesplay->targetblank);
$launchurl = $newwindow ? null : intersaberesplay_get_launch_url($cm, $course, $intersaberesplay);

echo $OUTPUT->header();
echo $OUTPUT->heading($intersaberesplay->name);
echo $OUTPUT->render_from_template('mod_intersaberesplay/player', [
    'launchurl' => $launchurl,
    'title' => $intersaberesplay->name,
    'newwindow' => $newwindow,
    'launchaction' => (new moodle_url('/mod/intersaberesplay/launch.php'))->out(false),
    'cmid' => $cm->id,
    'sesskey' => sesskey(),
]);

echo $OUTPUT->footer();
