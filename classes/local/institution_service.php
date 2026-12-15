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
 * Explicit institution registration and catalog synchronisation.
 *
 * @package    mod_intersaberesplay
 * @copyright  2026 Editora Intersaberes
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace mod_intersaberesplay\local;

defined('MOODLE_INTERNAL') || die();

require_once($CFG->libdir . '/filelib.php');

/**
 * Manage the Play institution and local activity catalog.
 *
 * @copyright  2026 Editora Intersaberes
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class institution_service {
    /** @var int Maximum time in seconds for each catalog request. */
    private const CATALOG_TIMEOUT = 10;

    /**
     * Register a demonstration institution without replacing an existing token.
     *
     * @return void
     */
    public function register_demo(): void {
        global $CFG, $SITE;

        if (get_config('mod_intersaberesplay', 'token')) {
            throw new \moodle_exception('tokenalreadyconfigured', 'mod_intersaberesplay');
        }

        $response = $this->request('cadastrar-instituicao-demo', [
            'site' => $SITE->fullname,
            'site_url' => $CFG->wwwroot,
            'support_name' => get_config('moodle', 'supportname'),
            'support_email' => get_config('moodle', 'supportemail'),
        ], 'demoregistrationfailed');
        if (empty($response['ok']) || empty($response['token_plugin']) || !is_string($response['token_plugin'])) {
            throw new \moodle_exception('demoregistrationfailed', 'mod_intersaberesplay');
        }
        if (get_config('mod_intersaberesplay', 'token')) {
            throw new \moodle_exception('tokenalreadyconfigured', 'mod_intersaberesplay');
        }
        if (!set_config('token', $response['token_plugin'], 'mod_intersaberesplay')) {
            throw new \moodle_exception('demoregistrationfailed', 'mod_intersaberesplay');
        }
    }

    /**
     * Fetch the catalog for the current token and store it in the current session.
     *
     * @return array
     */
    public function refresh_catalog(): array {
        global $SESSION;

        $token = get_config('mod_intersaberesplay', 'token');
        if (!$token) {
            throw new \moodle_exception('tokenrequired', 'mod_intersaberesplay');
        }

        $courses = $this->request('listar-cursos', ['token' => $token], 'catalogrequestfailed', self::CATALOG_TIMEOUT);
        if (empty($courses['ok']) || !isset($courses['lista']) || !is_array($courses['lista'])) {
            throw new \moodle_exception('catalogrequestfailed', 'mod_intersaberesplay');
        }
        $disciplines = $this->get_disciplines();
        $courseitems = [];
        foreach ($courses['lista'] as $course) {
            if (
                is_array($course) && isset($course['id_curso_instituicao'])
                    && $course['id_curso_instituicao'] === ''
            ) {
                continue;
            }
            if (
                !is_array($course) || !isset($course['id_curso_instituicao'], $course['nome_curso'])
                    || !filter_var($course['id_curso_instituicao'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]])
                    || !is_string($course['nome_curso'])
            ) {
                throw new \moodle_exception('catalogrequestfailed', 'mod_intersaberesplay');
            }
            $courseitems[] = $course;
        }
        $disciplineitems = [];
        foreach ($disciplines as $discipline) {
            if (
                is_array($discipline) && isset($discipline['id_disciplina_instituicao'])
                    && $discipline['id_disciplina_instituicao'] === ''
            ) {
                continue;
            }
            if (
                !is_array($discipline)
                    || !isset(
                        $discipline['id_disciplina_instituicao'],
                        $discipline['id_curso_instituicao'],
                        $discipline['nome_disciplina']
                    )
                    || !filter_var($discipline['id_disciplina_instituicao'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]])
                    || !filter_var($discipline['id_curso_instituicao'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]])
                    || !is_string($discipline['nome_disciplina'])
            ) {
                throw new \moodle_exception('catalogrequestfailed', 'mod_intersaberesplay');
            }
            $disciplineitems[] = $discipline;
        }
        if ($token !== get_config('mod_intersaberesplay', 'token')) {
            throw new \moodle_exception('catalogrequestfailed', 'mod_intersaberesplay');
        }
        $catalog = [
            'tokenhash' => hash('sha256', $token),
            'baseurl' => $this->base_url(),
            'courses' => $courseitems,
            'disciplines' => $disciplineitems,
        ];
        $SESSION->intersaberesplaycatalog = $catalog;
        return $catalog;
    }

    /**
     * Fetch disciplines from Play, optionally restricted to an institutional course.
     *
     * @param int $courseid Institutional course ID, or zero for all courses.
     * @return array
     */
    public function get_disciplines(int $courseid = 0): array {
        $token = get_config('mod_intersaberesplay', 'token');
        if (!$token) {
            throw new \moodle_exception('tokenrequired', 'mod_intersaberesplay');
        }

        $data = ['token' => $token];
        if ($courseid) {
            $data['idCursoInstituicao'] = $courseid;
        }
        $response = $this->request('listar-disciplinas', $data, 'catalogrequestfailed', self::CATALOG_TIMEOUT);
        if (empty($response['ok']) || !isset($response['lista']) || !is_array($response['lista'])) {
            throw new \moodle_exception('catalogrequestfailed', 'mod_intersaberesplay');
        }
        return $response['lista'];
    }

    /**
     * Return the locally stored catalog if it belongs to the configured token and service.
     *
     * @return array|null
     */
    public function get_catalog(): ?array {
        global $SESSION;

        $token = get_config('mod_intersaberesplay', 'token');
        if (!$token || empty($SESSION->intersaberesplaycatalog)) {
            return null;
        }
        $catalog = $SESSION->intersaberesplaycatalog;
        if (
            !is_array($catalog) || !isset($catalog['tokenhash'], $catalog['baseurl'], $catalog['courses'], $catalog['disciplines'])
                || !is_array($catalog['courses']) || !is_array($catalog['disciplines'])
                || $catalog['tokenhash'] !== hash('sha256', $token) || $catalog['baseurl'] !== $this->base_url()
        ) {
            return null;
        }
        return $catalog;
    }

    /**
     * Save display names from the session catalog, preserving unchanged selections.
     *
     * @param \stdClass $activity Activity being saved.
     * @param \stdClass|null $previous Previously saved activity.
     * @return void
     */
    public function set_selection_names(\stdClass $activity, ?\stdClass $previous = null): void {
        $samecourse = $previous && (int)$previous->curso === (int)$activity->curso;
        $samediscipline = $samecourse && (int)$previous->disciplina === (int)$activity->disciplina;
        $activity->cursoname = $samecourse ? ($previous->cursoname ?? '') : '';
        $activity->disciplinaname = $samediscipline ? ($previous->disciplinaname ?? '') : '';

        $catalog = $this->get_catalog();
        foreach ($catalog['courses'] ?? [] as $course) {
            if ((int)$course['id_curso_instituicao'] === (int)$activity->curso) {
                $activity->cursoname = $course['nome_curso'];
                break;
            }
        }
        foreach ($catalog['disciplines'] ?? [] as $discipline) {
            if (
                (int)$discipline['id_curso_instituicao'] === (int)$activity->curso
                    && (int)$discipline['id_disciplina_instituicao'] === (int)$activity->disciplina
            ) {
                $activity->disciplinaname = $discipline['nome_disciplina'];
                break;
            }
        }
    }

    /**
     * Return the configured service URL.
     *
     * @return string
     */
    private function base_url(): string {
        return rtrim(defined('INTERSABERES_PLAY_URL') ? INTERSABERES_PLAY_URL : 'https://play.intersaberes.com', '/');
    }

    /**
     * Request and decode a response from the institution API.
     *
     * @param string $endpoint API endpoint.
     * @param array $data Request parameters.
     * @param string $errorcode Error to report when the request fails.
     * @param int $timeout Maximum request time in seconds.
     * @return array
     */
    private function request(string $endpoint, array $data, string $errorcode, int $timeout = 60): array {
        $url = $this->base_url() . '/api/instituicao/' . $endpoint;
        $curl = new \curl();
        $curl->setopt(['CURLOPT_TIMEOUT' => $timeout]);
        $response = $curl->post($url, $data);
        $info = $curl->get_info();
        $status = $info['http_code'] ?? 0;
        $decoded = is_string($response) ? json_decode($response, true) : null;
        if ($curl->get_errno() || $status < 200 || $status >= 300 || !is_array($decoded)) {
            throw new \moodle_exception($errorcode, 'mod_intersaberesplay');
        }
        return $decoded;
    }
}
