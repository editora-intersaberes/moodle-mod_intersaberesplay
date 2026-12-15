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
 * Institution service tests.
 *
 * @package    mod_intersaberesplay
 * @copyright  2026 Editora Intersaberes
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace mod_intersaberesplay;

use mod_intersaberesplay\local\institution_service;

/**
 * Tests for explicit registration and session catalog handling.
 *
 * @copyright  2026 Editora Intersaberes
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @covers     \mod_intersaberesplay\local\institution_service
 */
final class institution_service_test extends \advanced_testcase {
    /**
     * A failed registration must not save a token, and an existing token must not be replaced.
     */
    public function test_registration_preserves_existing_token(): void {
        $this->resetAfterTest();
        set_config('token', '', 'mod_intersaberesplay');
        $service = new institution_service();
        \curl::mock_response(json_encode(['ok' => false]));
        try {
            $service->register_demo();
            $this->fail('A failed registration must throw an exception.');
        } catch (\moodle_exception $exception) {
            $this->assertSame('demoregistrationfailed', $exception->errorcode);
        }
        $this->assertSame('', get_config('mod_intersaberesplay', 'token'));

        \curl::mock_response(json_encode(['ok' => true, 'token_plugin' => 'demo-token']));
        $service->register_demo();
        $this->assertSame('demo-token', get_config('mod_intersaberesplay', 'token'));

        try {
            $service->register_demo();
            $this->fail('An existing token must not be replaced.');
        } catch (\moodle_exception $exception) {
            $this->assertSame('tokenalreadyconfigured', $exception->errorcode);
        }
        $this->assertSame('demo-token', get_config('mod_intersaberesplay', 'token'));
    }

    /**
     * Catalogs are fetched on request, omit API placeholders and are scoped to the current token.
     */
    public function test_catalog_is_loaded_for_the_current_token(): void {
        global $SESSION;

        $this->resetAfterTest();
        unset($SESSION->intersaberesplaycatalog);
        $service = new institution_service();
        set_config('token', 'token-one', 'mod_intersaberesplay');
        $this->assertNull($service->get_catalog());

        \curl::mock_response(json_encode(['ok' => true, 'lista' => [
            ['id_disciplina_instituicao' => '', 'id_curso_instituicao' => '', 'nome_disciplina' => 'Selecione'],
            ['id_disciplina_instituicao' => '2', 'id_curso_instituicao' => '1', 'nome_disciplina' => 'Discipline'],
        ]]));
        \curl::mock_response(json_encode(['ok' => true, 'lista' => [
            ['id_curso_instituicao' => '', 'nome_curso' => 'Selecione'],
            ['id_curso_instituicao' => '1', 'nome_curso' => 'Course'],
        ]]));
        $catalog = $service->refresh_catalog();
        $this->assertCount(1, $catalog['courses']);
        $this->assertCount(1, $catalog['disciplines']);
        $this->assertSame($catalog, $service->get_catalog());

        \curl::mock_response(json_encode(['ok' => false]));
        \curl::mock_response(json_encode(['ok' => true, 'lista' => []]));
        try {
            $service->refresh_catalog();
            $this->fail('An unsuccessful catalog response must throw an exception.');
        } catch (\moodle_exception $exception) {
            $this->assertSame('catalogrequestfailed', $exception->errorcode);
        }
        $this->assertSame($catalog, $service->get_catalog());
        set_config('token', 'token-two', 'mod_intersaberesplay');
        $this->assertNull($service->get_catalog());
        unset($SESSION->intersaberesplaycatalog);
    }

    /**
     * Discipline requests report invalid responses instead of returning an empty list.
     */
    public function test_get_disciplines(): void {
        $this->resetAfterTest();
        set_config('token', 'token-one', 'mod_intersaberesplay');
        $service = new institution_service();
        $disciplines = [['id_disciplina_instituicao' => 2, 'id_curso_instituicao' => 1, 'nome_disciplina' => 'Discipline']];
        \curl::mock_response(json_encode(['ok' => true, 'lista' => $disciplines]));
        $this->assertSame($disciplines, $service->get_disciplines(1));

        \curl::mock_response(json_encode(['ok' => false]));
        $this->expectException(\moodle_exception::class);
        $this->expectExceptionMessage(get_string('catalogrequestfailed', 'mod_intersaberesplay'));
        $service->get_disciplines(1);
    }

    /**
     * Display names survive a new session but cannot be reused for different IDs.
     */
    public function test_selection_names_survive_session_end(): void {
        global $SESSION;

        $this->resetAfterTest();
        set_config('token', 'token-one', 'mod_intersaberesplay');
        $service = new institution_service();
        \curl::mock_response(json_encode(['ok' => true, 'lista' => [
            ['id_disciplina_instituicao' => 2, 'id_curso_instituicao' => 1, 'nome_disciplina' => 'Discipline'],
        ]]));
        \curl::mock_response(json_encode(['ok' => true, 'lista' => [
            ['id_curso_instituicao' => 1, 'nome_curso' => 'Course'],
        ]]));
        $service->refresh_catalog();
        $activity = (object)['curso' => 1, 'disciplina' => 2];
        $service->set_selection_names($activity);
        $this->assertSame('Course', $activity->cursoname);
        $this->assertSame('Discipline', $activity->disciplinaname);

        unset($SESSION->intersaberesplaycatalog);
        $updated = (object)['curso' => 1, 'disciplina' => 2, 'cursoname' => 'Untrusted input'];
        $service->set_selection_names($updated, $activity);
        $this->assertSame('Course', $updated->cursoname);
        $this->assertSame('Discipline', $updated->disciplinaname);

        $updated->disciplina = 3;
        $service->set_selection_names($updated, $activity);
        $this->assertSame('Course', $updated->cursoname);
        $this->assertSame('', $updated->disciplinaname);

        $updated->curso = 4;
        $updated->disciplina = 2;
        $service->set_selection_names($updated, $activity);
        $this->assertSame('', $updated->cursoname);
        $this->assertSame('', $updated->disciplinaname);
    }
}
