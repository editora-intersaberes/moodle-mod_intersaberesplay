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
 * List the Intersaberes Play activities in a course.
 *
 * @package    mod_intersaberesplay
 * @copyright  2026 Editora Intersaberes
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

require_once('../../config.php');

$id = required_param('id', PARAM_INT);
$course = $DB->get_record('course', ['id' => $id], '*', MUST_EXIST);

require_course_login($course, true);

$context = context_course::instance($course->id);
$PAGE->set_context($context);
$PAGE->set_url('/mod/intersaberesplay/index.php', ['id' => $course->id]);
$PAGE->set_pagelayout('incourse');
$title = get_string('modulenameplural', 'mod_intersaberesplay');
$PAGE->set_title(format_string($course->shortname) . ': ' . $title);
$PAGE->set_heading($course->fullname);
$PAGE->navbar->add($title);

$event = \mod_intersaberesplay\event\course_module_instance_list_viewed::create(['context' => $context]);
$event->add_record_snapshot('course', $course);
$event->trigger();

echo $OUTPUT->header();
echo $OUTPUT->heading($title);

$instances = get_all_instances_in_course('intersaberesplay', $course);
$usesections = course_format_uses_sections($course->format);
$table = new html_table();
$table->attributes['class'] = 'generaltable mod_index';
$table->head = [get_string('name'), get_string('moduleintro')];
if ($usesections) {
    array_unshift($table->head, get_string('sectionname', 'format_' . $course->format));
}

foreach ($instances as $instance) {
    $modulecontext = context_module::instance($instance->coursemodule);
    if (!has_capability('mod/intersaberesplay:view', $modulecontext)) {
        continue;
    }
    $name = html_writer::link(
        new moodle_url('/mod/intersaberesplay/view.php', ['id' => $instance->coursemodule]),
        format_string($instance->name, true, ['context' => $modulecontext]),
        $instance->visible ? [] : ['class' => 'dimmed']
    );
    $row = [$name, format_module_intro('intersaberesplay', $instance, $instance->coursemodule)];
    if ($usesections) {
        array_unshift($row, get_section_name($course, $instance->section));
    }
    $table->data[] = $row;
}

if ($table->data) {
    echo html_writer::table($table);
} else {
    echo $OUTPUT->notification(get_string('thereareno', 'moodle', $title), 'info');
    echo $OUTPUT->continue_button(new moodle_url('/course/view.php', ['id' => $course->id]));
}

echo $OUTPUT->footer();
