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
 * Library of interface functions and constants.
 *
 * @package    mod_intersaberesplay
 * @copyright  2026 Editora Intersaberes
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

require_once($CFG->dirroot . '/mod/intersaberesplay/classes/local/play_service.php');
use mod_intersaberesplay\local\play_service;

/**
 * Request a player URL for the current user and activity.
 *
 * @param stdClass $cm Course module.
 * @param stdClass $course Course.
 * @param stdClass $intersaberesplay Activity instance.
 * @return string Validated player URL.
 */
function intersaberesplay_get_launch_url($cm, $course, $intersaberesplay): string {
    global $CFG, $USER;

    $postdata = [
        'user_id' => $USER->id,
        'name' => fullname($USER),
        'email' => $USER->email,
        'course_id' => $course->id,
        'activity_id' => $cm->id,
        'site_url' => $CFG->wwwroot,
        'id_disciplina_instituicao' => $intersaberesplay->disciplina,
        'token' => get_config('mod_intersaberesplay', 'token'),
    ];

    return (new play_service())->access_via_plugin($postdata);
}

/**
 * Add a new intersaberesplay activity instance.
 *
 * @param stdClass $data The data from the form.
 * @param stdClass $mform The form instance.
 * @return int The ID of the created instance.
 */
function intersaberesplay_add_instance($data, $mform = null) {
    global $DB;

    // Add timestamps.
    $data->timecreated = time();
    $data->timemodified = time();

    // Store owning course.
    if (!isset($data->course)) {
        $data->course = 0;
    }

    // Ensure that custom fields exist.
    if (!isset($data->curso)) {
        $data->curso = 0;
    }
    if (!isset($data->disciplina)) {
        $data->disciplina = 0;
    }

    if (empty($data->targetblank)) {
        $data->targetblank = 0;
    }

    (new \mod_intersaberesplay\local\institution_service())->set_selection_names($data);

    // Insert record and return the ID.
    $data->id = $DB->insert_record('intersaberesplay', $data);

    intersaberesplay_update_grades($data);

    return $data->id;
}

/**
 * Update an intersaberesplay activity instance.
 *
 * @param stdClass $data The data from the form.
 * @param stdClass $mform The form instance.
 * @return bool True if successful.
 */
function intersaberesplay_update_instance($data, $mform = null) {
    global $DB;

    // Update timestamps.
    $data->timemodified = time();

    // Moodle sends the "instance" field in the form when editing.
    $data->id = $data->instance;

    // Ensure that custom fields exist.
    if (!isset($data->curso)) {
        $data->curso = 0;
    }
    if (!isset($data->disciplina)) {
        $data->disciplina = 0;
    }

    if (empty($data->targetblank)) {
        $data->targetblank = 0;
    }

    // Update the record.
    $previous = $DB->get_record('intersaberesplay', ['id' => $data->id], '*', MUST_EXIST);
    (new \mod_intersaberesplay\local\institution_service())->set_selection_names($data, $previous);
    $result = $DB->update_record('intersaberesplay', $data);
    intersaberesplay_update_grades($data);
    return $result;
}

/**
 * Update locally stored grade items without requesting data from Play.
 *
 * Play creates items, including their maximum grades, through Moodle's grade
 * web service. Keep its item numbers and labels for separate tests.
 *
 * @param stdClass $intersaberesplay The activity instance.
 * @param mixed $grades Grades for item zero, 'reset' for all items, or null for metadata only.
 * @return int Result of grade_update.
 */
function intersaberesplay_grade_item_update($intersaberesplay, $grades = null) {
    global $CFG;
    require_once($CFG->libdir . '/gradelib.php');

    $items = grade_item::fetch_all([
        'courseid' => $intersaberesplay->course,
        'itemtype' => 'mod',
        'itemmodule' => 'intersaberesplay',
        'iteminstance' => $intersaberesplay->id,
    ]);
    if ($grades !== null && $grades !== 'reset') {
        $hasprimary = false;
        foreach ($items ?: [] as $item) {
            if ((int)$item->itemnumber === 0) {
                $hasprimary = true;
                break;
            }
        }
        if (!$hasprimary) {
            debugging('Cannot update Intersaberes Play grades before Play defines grade item zero.', DEBUG_DEVELOPER);
            return GRADE_UPDATE_FAILED;
        }
    }

    foreach ($items ?: [] as $item) {
        $itemgrades = $grades !== 'reset' && (int)$item->itemnumber === 0 ? $grades : null;
        if ($grades !== 'reset' && $itemgrades === null && $item->is_locked()) {
            continue;
        }
        $params = [
            'itemname' => $item->itemname,
            'gradetype' => $item->gradetype,
            'grademax' => $item->grademax,
            'grademin' => $item->grademin,
        ];
        if ($grades === 'reset') {
            $params['reset'] = true;
        }
        $result = grade_update(
            'mod/intersaberesplay',
            $intersaberesplay->course,
            'mod',
            'intersaberesplay',
            $intersaberesplay->id,
            $item->itemnumber,
            $itemgrades,
            $params
        );
        if ($result !== GRADE_UPDATE_OK) {
            return $result;
        }
    }

    // A new activity has no grade items until Play sends its first result.
    return GRADE_UPDATE_OK;
}

/**
 * Refresh the gradebook metadata, preserving grades received through the web service.
 *
 * There is no separate local submission table from which to rebuild grades.
 *
 * @param stdClass $intersaberesplay The activity instance.
 * @param int $userid Optional user ID, unused because existing grades are not resubmitted.
 * @param bool $nullifnone Unused; missing results must not clear received grades.
 * @return void
 */
function intersaberesplay_update_grades($intersaberesplay, $userid = 0, $nullifnone = true) {
    if (intersaberesplay_grade_item_update($intersaberesplay) !== GRADE_UPDATE_OK) {
        throw new moodle_exception('gradeupdatefailed', 'mod_intersaberesplay');
    }
}

/**
 * Delete all grade items belonging to an activity.
 *
 * @param stdClass $intersaberesplay The activity instance.
 * @return int Result of grade_update.
 */
function intersaberesplay_grade_item_delete($intersaberesplay) {
    global $CFG;
    require_once($CFG->libdir . '/gradelib.php');

    $items = grade_item::fetch_all([
        'courseid' => $intersaberesplay->course,
        'itemtype' => 'mod',
        'itemmodule' => 'intersaberesplay',
        'iteminstance' => $intersaberesplay->id,
    ]);
    foreach ($items ?: [] as $item) {
        $result = grade_update(
            'mod/intersaberesplay',
            $intersaberesplay->course,
            'mod',
            'intersaberesplay',
            $intersaberesplay->id,
            $item->itemnumber,
            null,
            ['deleted' => true]
        );
        if ($result !== GRADE_UPDATE_OK) {
            return $result;
        }
    }
    return GRADE_UPDATE_OK;
}

/**
 * Check whether the intersaberesplay module supports a feature.
 *
 * @param string $feature The feature.
 * @return bool|null True/false if the feature is supported, null if not.
 */
function intersaberesplay_supports($feature) {
    switch ($feature) {
        case FEATURE_GRADE_HAS_GRADE:
            return true;
        case FEATURE_GRADE_OUTCOMES:
            return false;
        case FEATURE_MOD_INTRO:
            return true;
        case FEATURE_BACKUP_MOODLE2:
            return true;
        case FEATURE_COMPLETION_TRACKS_VIEWS:
            return true;
        default:
            return null;
    }
}

/**
 * Delete an intersaberesplay activity instance.
 *
 * @param int $id The ID of the module instance.
 * @return bool True if successful.
 */
function intersaberesplay_delete_instance($id) {
    global $DB;

    // Check if the record exists.
    if (!$record = $DB->get_record('intersaberesplay', ['id' => $id])) {
        return false;
    }

    if (intersaberesplay_grade_item_delete($record) !== GRADE_UPDATE_OK) {
        throw new moodle_exception('gradeupdatefailed', 'mod_intersaberesplay');
    }

    // Delete the main instance.
    $DB->delete_records('intersaberesplay', ['id' => $id]);

    return true;
}
