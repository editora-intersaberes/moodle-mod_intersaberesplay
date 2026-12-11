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
 * Launch an Intersaberes Play activity in a new tab.
 *
 * @package    mod_intersaberesplay
 * @copyright  2026 Editora Intersaberes
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

require_once('../../config.php');
require_once('lib.php');

if (!data_submitted()) {
    throw new moodle_exception('invalidrequest', 'error');
}

$id = required_param('id', PARAM_INT);
$cm = get_coursemodule_from_id('intersaberesplay', $id, 0, false, MUST_EXIST);
$course = $DB->get_record('course', ['id' => $cm->course], '*', MUST_EXIST);
$intersaberesplay = $DB->get_record('intersaberesplay', ['id' => $cm->instance], '*', MUST_EXIST);

require_login($course, true, $cm);
require_sesskey();
require_capability('mod/intersaberesplay:view', context_module::instance($cm->id));

$launchurl = intersaberesplay_get_launch_url($cm, $course, $intersaberesplay);
header('Cache-Control: no-store, private');
header('Referrer-Policy: no-referrer');
redirect($launchurl);
