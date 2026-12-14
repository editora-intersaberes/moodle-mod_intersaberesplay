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
 * Load the Play catalog at the activity editor's request.
 *
 * @package    mod_intersaberesplay
 * @copyright  2026 Editora Intersaberes
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

require_once(__DIR__ . '/../../config.php');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    throw new moodle_exception('invalidrequest', 'error');
}
$courseid = required_param('courseid', PARAM_INT);
$cmid = optional_param('cmid', 0, PARAM_INT);
$course = $DB->get_record('course', ['id' => $courseid], '*', MUST_EXIST);
if ($cmid) {
    $cm = get_coursemodule_from_id('intersaberesplay', $cmid, $courseid, false, MUST_EXIST);
    require_login($course, false, $cm);
    require_capability('moodle/course:manageactivities', context_module::instance($cmid));
} else {
    require_login($course);
    require_capability('mod/intersaberesplay:addinstance', context_course::instance($courseid));
}
require_sesskey();

$catalog = (new \mod_intersaberesplay\local\institution_service())->refresh_catalog();
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');
echo json_encode(['courses' => $catalog['courses'], 'disciplines' => $catalog['disciplines']]);
