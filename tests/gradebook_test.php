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
 * Gradebook integration tests.
 *
 * @package    mod_intersaberesplay
 * @copyright  2026 Editora Intersaberes
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace mod_intersaberesplay;

/**
 * Test the lifecycle of grades supplied by Play.
 *
 * @copyright  2026 Editora Intersaberes
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @covers     ::intersaberesplay_grade_item_update
 * @covers     ::intersaberesplay_update_grades
 * @covers     ::intersaberesplay_grade_item_delete
 * @covers     ::intersaberesplay_delete_instance
 */
final class gradebook_test extends \advanced_testcase {
    /**
     * Create an activity without requiring an external catalog.
     *
     * @return \stdClass
     */
    private function create_activity(): \stdClass {
        global $CFG, $DB;

        require_once($CFG->dirroot . '/mod/intersaberesplay/lib.php');
        require_once($CFG->libdir . '/gradelib.php');
        require_once($CFG->dirroot . '/course/lib.php');

        $course = $this->getDataGenerator()->create_course();
        $activity = (object)[
            'course' => $course->id,
            'name' => 'Play activity',
            'intro' => '',
            'introformat' => FORMAT_HTML,
            'modname' => 'intersaberesplay',
        ];
        $activity->id = intersaberesplay_add_instance($activity);
        $cmid = add_course_module((object)[
            'course' => $course->id,
            'module' => $DB->get_field('modules', 'id', ['name' => 'intersaberesplay'], MUST_EXIST),
            'instance' => $activity->id,
            'section' => 0,
            'visible' => 1,
        ]);
        course_add_cm_to_section($course, $cmid, 0);
        return $activity;
    }

    /**
     * Duplicate an activity using the API available in this Moodle version.
     *
     * @param \stdClass $course Course.
     * @param \cm_info $cm Course module.
     * @return \stdClass|\cm_info|false|null Duplicated course module.
     */
    private function duplicate_activity(\stdClass $course, \cm_info $cm) {
        if (class_exists(\core_courseformat\formatactions::class)) {
            $actions = \core_courseformat\formatactions::cm($course);
            if (method_exists($actions, 'duplicate')) {
                return $actions->duplicate($cm->id);
            }
        }

        return duplicate_module($course, $cm);
    }

    /**
     * New/duplicated activities must not invent grade items before Play sends results.
     */
    public function test_refresh_without_results_does_not_create_grade_items(): void {
        global $DB;

        $this->resetAfterTest();
        $this->setAdminUser();
        $activity = $this->create_activity();

        $this->assertTrue(grade_update_mod_grades($activity));
        $this->assertFalse($DB->record_exists('grade_items', [
            'itemmodule' => 'intersaberesplay',
            'iteminstance' => $activity->id,
        ]));
    }

    /**
     * The backup/restore path used for duplication keeps separate grade definitions.
     */
    public function test_duplication_preserves_item_numbers_and_maximum_grades(): void {
        $this->resetAfterTest();
        $this->setAdminUser();
        $activity = $this->create_activity();
        foreach ([0 => 10, 1 => 100] as $number => $maximum) {
            grade_update(
                'play',
                $activity->course,
                'mod',
                'intersaberesplay',
                $activity->id,
                $number,
                null,
                ['itemname' => 'Result ' . $number, 'gradetype' => GRADE_TYPE_VALUE, 'grademax' => $maximum]
            );
        }

        $course = get_course($activity->course);
        $cm = get_fast_modinfo($course)->instances['intersaberesplay'][$activity->id];
        $copy = $this->duplicate_activity($course, $cm);
        $this->assertNotNull($copy);
        $items = \grade_item::fetch_all([
            'itemmodule' => 'intersaberesplay', 'iteminstance' => $copy->instance,
        ]);
        $this->assertCount(2, $items);
        foreach ($items as $item) {
            $this->assertEquals((int)$item->itemnumber === 0 ? 10 : 100, $item->grademax);
            $this->assertSame('Result ' . $item->itemnumber, $item->itemname);
        }
    }

    /**
     * The backup/restore path used for duplication keeps activity description files.
     */
    public function test_duplication_preserves_intro_files(): void {
        $this->resetAfterTest();
        $this->setAdminUser();
        $activity = $this->create_activity();
        $course = get_course($activity->course);
        $cm = get_fast_modinfo($course)->instances['intersaberesplay'][$activity->id];
        $fs = get_file_storage();
        $fs->create_file_from_string([
            'contextid' => \context_module::instance($cm->id)->id,
            'component' => 'mod_intersaberesplay',
            'filearea' => 'intro',
            'itemid' => 0,
            'filepath' => '/',
            'filename' => 'description.png',
        ], 'description image');

        $copy = $this->duplicate_activity($course, $cm);
        $this->assertNotEmpty($copy);
        $copiedfile = $fs->get_file(
            \context_module::instance($copy->id)->id,
            'mod_intersaberesplay',
            'intro',
            0,
            '/',
            'description.png'
        );

        $this->assertNotFalse($copiedfile);
        $this->assertSame('description image', $copiedfile->get_content());
    }

    /**
     * Refreshing must preserve separate test limits, labels and results.
     */
    public function test_refresh_preserves_received_grades_and_locked_items(): void {
        $this->resetAfterTest();
        $this->setAdminUser();
        $activity = $this->create_activity();
        $user = $this->getDataGenerator()->create_user();

        foreach ([0 => [10, 7.5], 1 => [100, 84]] as $number => [$maximum, $grade]) {
            $this->assertSame(GRADE_UPDATE_OK, grade_update(
                'play',
                $activity->course,
                'mod',
                'intersaberesplay',
                $activity->id,
                $number,
                ['userid' => $user->id, 'rawgrade' => $grade],
                ['itemname' => 'Result ' . $number, 'gradetype' => GRADE_TYPE_VALUE, 'grademax' => $maximum]
            ));
        }

        $this->assertTrue(grade_update_mod_grades($activity));
        intersaberesplay_update_grades($activity, $user->id, true);
        grade_regrade_final_grades($activity->course);

        foreach ([0 => [10, 7.5], 1 => [100, 84]] as $number => [$maximum, $grade]) {
            $item = \grade_item::fetch([
                'itemtype' => 'mod', 'itemmodule' => 'intersaberesplay',
                'iteminstance' => $activity->id, 'itemnumber' => $number,
            ]);
            $this->assertEquals($maximum, $item->grademax);
            $this->assertSame('Result ' . $number, $item->itemname);
            $stored = \grade_grade::fetch(['itemid' => $item->id, 'userid' => $user->id]);
            $this->assertEquals($grade, $stored->rawgrade);
            $item->set_locked(1);
            $this->assertTrue($item->is_locked());
        }
        intersaberesplay_update_grades($activity);
        $primary = \grade_item::fetch([
            'itemmodule' => 'intersaberesplay', 'iteminstance' => $activity->id, 'itemnumber' => 0,
        ]);
        $primary->set_locked(0);
        $this->assertSame(
            GRADE_UPDATE_OK,
            intersaberesplay_grade_item_update($activity, ['userid' => $user->id, 'rawgrade' => 8])
        );
        $stored = \grade_grade::fetch(['itemid' => $primary->id, 'userid' => $user->id]);
        $this->assertEquals(8, $stored->rawgrade);
    }

    /**
     * Explicit resets and activity deletion must cover every Play item number.
     */
    public function test_reset_and_delete_cover_all_activity_items(): void {
        global $DB;

        $this->resetAfterTest();
        $this->setAdminUser();
        $activity = $this->create_activity();
        $other = $this->create_activity();
        $user = $this->getDataGenerator()->create_user();
        foreach ([$activity, $other] as $instance) {
            foreach ([0, 1] as $number) {
                grade_update(
                    'play',
                    $instance->course,
                    'mod',
                    'intersaberesplay',
                    $instance->id,
                    $number,
                    ['userid' => $user->id, 'rawgrade' => 5],
                    ['itemname' => 'Test', 'gradetype' => GRADE_TYPE_VALUE, 'grademax' => 10]
                );
            }
        }

        $this->assertSame(GRADE_UPDATE_OK, intersaberesplay_grade_item_update($activity, 'reset'));
        $gradeitems = \grade_item::fetch_all([
            'itemmodule' => 'intersaberesplay', 'iteminstance' => $activity->id,
        ]);
        foreach ($gradeitems as $item) {
            $this->assertFalse($DB->record_exists('grade_grades', ['itemid' => $item->id]));
        }

        $this->assertTrue(intersaberesplay_delete_instance($activity->id));
        $this->assertFalse($DB->record_exists('grade_items', [
            'itemmodule' => 'intersaberesplay', 'iteminstance' => $activity->id,
        ]));
        $this->assertCount(2, \grade_item::fetch_all([
            'itemmodule' => 'intersaberesplay', 'iteminstance' => $other->id,
        ]));
    }
}
