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
 * Tests for the plugin's output templates.
 *
 * @package    mod_intersaberesplay
 * @copyright  2026 Editora Intersaberes
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace mod_intersaberesplay;

/**
 * Tests for registration and catalog action states.
 *
 * @copyright  2026 Editora Intersaberes
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @coversNothing
 */
final class output_test extends \advanced_testcase {
    /**
     * The registration form must only appear when an institution has no token.
     */
    public function test_institution_template(): void {
        global $OUTPUT;

        $this->resetAfterTest();
        $this->setAdminUser();
        $context = [
            'needsregistration' => true,
            'registrationurl' => '/institution.php',
            'sesskey' => 'test-key',
            'settingsurl' => '/settings.php',
        ];
        $html = $OUTPUT->render_from_template('mod_intersaberesplay/institution', $context);
        $this->assertStringContainsString('name="action" value="register"', $html);
        $this->assertStringContainsString('name="sesskey" value="test-key"', $html);
        $this->assertStringContainsString('href="/settings.php"', $html);

        $context['needsregistration'] = false;
        $html = $OUTPUT->render_from_template('mod_intersaberesplay/institution', $context);
        $this->assertStringNotContainsString('name="action" value="register"', $html);
        $this->assertStringContainsString(get_string('integrationready', 'mod_intersaberesplay'), $html);
    }

    /**
     * The catalog action retains its accessible state and escapes its label.
     */
    public function test_catalog_action_template(): void {
        global $OUTPUT;

        $this->resetAfterTest();
        $this->setAdminUser();
        $html = $OUTPUT->render_from_template('mod_intersaberesplay/catalog_action', [
            'configured' => true,
            'catalogvisible' => 'false',
            'buttonlabel' => '<Catalog>',
        ]);
        $this->assertStringContainsString('id="intersaberesplay-loadcatalog"', $html);
        $this->assertStringContainsString('aria-expanded="false"', $html);
        $this->assertStringContainsString('&lt;Catalog&gt;', $html);
        $this->assertStringContainsString('aria-live="polite"', $html);

        $html = $OUTPUT->render_from_template('mod_intersaberesplay/catalog_action', ['configured' => false]);
        $this->assertStringNotContainsString('id="intersaberesplay-loadcatalog"', $html);
        $this->assertStringContainsString(get_string('tokenrequired', 'mod_intersaberesplay'), $html);
    }
}
