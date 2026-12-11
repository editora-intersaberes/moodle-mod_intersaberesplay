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
 * Intersaberes Play service class for API communication.
 *
 * @package    mod_intersaberesplay
 * @copyright  2026 Editora Intersaberes
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace mod_intersaberesplay\local;

defined('MOODLE_INTERNAL') || die();

require_once($CFG->libdir . '/filelib.php');

/**
 * PlayService class for handling API communication with Intersaberes Play platform.
 *
 * @copyright  2026 Editora Intersaberes
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class play_service {
    /** @var string The base URL for the API. */
    private $baseurl;

    /**
     * Constructor.
     */
    public function __construct() {
        $this->baseurl = 'https://play.intersaberes.com';
        if (defined('INTERSABERES_PLAY_URL')) {
            $this->baseurl = INTERSABERES_PLAY_URL;
        }
    }

    /**
     * Request a launch URL for the player.
     *
     * @param array $data Parameters to send.
     * @return string Validated player URL.
     */
    public function access_via_plugin(array $data): string {
        global $CFG;

        $data['response_format'] = 'json';
        $response = $this->request('api/player/rotas', $data, true);
        return self::validate_launch_response($response, $CFG->wwwroot, $this->baseurl);
    }

    /**
     * Validate the player API response and its destination.
     *
     * @param string $response JSON response from the player API.
     * @param string $siteurl Moodle site URL.
     * @param string $baseurl Configured Play API URL.
     * @return string Validated player URL.
     */
    public static function validate_launch_response(string $response, string $siteurl, string $baseurl): string {
        $data = json_decode($response);
        $url = is_object($data) && isset($data->launch_url) ? $data->launch_url : null;
        if (!is_string($url) || preg_match('/[\x00-\x20\x7f\\\\]/', $url)
                || (filter_var($url, FILTER_VALIDATE_URL) === false
                    && !preg_match('~\Ahttps?://[a-z0-9](?:[a-z0-9_-]*[a-z0-9])?(?::[0-9]{1,5})?(?:[/?#][^\x00-\x20\x7f\\\\]*)?\z~i',
                        $url))) {
            throw new \moodle_exception('invalidlaunchresponse', 'mod_intersaberesplay');
        }

        $parts = parse_url($url);
        $site = parse_url($siteurl);
        $base = parse_url($baseurl);
        if ($parts === false || $site === false || $base === false
                || empty($parts['scheme']) || empty($parts['host'])
                || empty($site['scheme']) || empty($site['host']) || empty($base['scheme']) || empty($base['host'])
                || isset($parts['user']) || isset($parts['pass']) || isset($base['user']) || isset($base['pass'])
                || preg_match('/[\x00-\x20\x7f\\\\]/', $baseurl)) {
            throw new \moodle_exception('invalidlaunchresponse', 'mod_intersaberesplay');
        }

        $scheme = strtolower($parts['scheme']);
        $host = strtolower($parts['host']);
        $sitescheme = strtolower($site['scheme']);
        $sitehost = strtolower($site['host']);
        $basescheme = strtolower($base['scheme']);
        $basehost = strtolower($base['host']);
        if (!in_array($scheme, ['http', 'https'], true) || !in_array($sitescheme, ['http', 'https'], true)
                || $scheme !== $basescheme || $host !== $basehost) {
            throw new \moodle_exception('invalidlaunchresponse', 'mod_intersaberesplay');
        }

        $port = $parts['port'] ?? ($scheme === 'https' ? 443 : 80);
        $baseport = $base['port'] ?? ($basescheme === 'https' ? 443 : 80);
        $siteport = $site['port'] ?? ($sitescheme === 'https' ? 443 : 80);
        if ($port !== $baseport || ($host === $sitehost && $scheme === $sitescheme && $port === $siteport)) {
            throw new \moodle_exception('invalidlaunchresponse', 'mod_intersaberesplay');
        }

        return $url;
    }

    /**
     * Get the maximum weight of tests.
     *
     * @param array $data Parameters to send.
     * @return string API response.
     */
    public function get_maximum_test_weight(array $data): string {
        return $this->request('api/player/buscar-peso-maximo', $data);
    }

    /**
     * Send HTTP request to the API.
     * 
     * @param string $endpoint The API endpoint.
     * @param array $data The data to send.
     * @param bool $checkstatus Whether to reject unsuccessful HTTP responses.
     * @return string The API response.
     */
    private function request(string $endpoint, array $data = [], bool $checkstatus = false): string {
        $url = rtrim($this->baseurl, '/') . '/' . ltrim($endpoint, '/');

        $curl = new \curl();
        $curl->setopt([
            'CURLOPT_TIMEOUT' => 60,
            'CURLOPT_SSL_VERIFYPEER' => strpos($url, 'https://') === 0,
        ]);

        $response = $curl->post($url, $data);

        if ($checkstatus) {
            $info = $curl->get_info();
            $status = $info['http_code'] ?? 0;
            if ($curl->get_errno() || $status < 200 || $status >= 300 || !is_string($response)) {
                throw new \moodle_exception('launchrequestfailed', 'mod_intersaberesplay');
            }
        }

        return $response;
    }
}
