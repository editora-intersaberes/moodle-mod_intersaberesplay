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
 * Privacy Subsystem implementation for mod_intersaberesplay.
 *
 * @package    mod_intersaberesplay
 * @copyright  2026 Editora Intersaberes
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace mod_intersaberesplay\privacy;

use core_privacy\local\metadata\collection;

/**
 * Privacy Subsystem for mod_intersaberesplay.
 *
 * @copyright  2026 Editora Intersaberes
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class provider implements \core_privacy\local\metadata\provider {
    /**
     * Describe the data sent to the Intersaberes Play service.
     *
     * @param collection $items The initialised collection to add items to.
     * @return collection
     */
    public static function get_metadata(collection $items): collection {
        $items->add_external_location_link('play', [
            'user_id' => 'privacy:metadata:play:user_id',
            'name' => 'privacy:metadata:play:name',
            'email' => 'privacy:metadata:play:email',
            'course_id' => 'privacy:metadata:play:course_id',
            'activity_id' => 'privacy:metadata:play:activity_id',
            'id_disciplina_instituicao' => 'privacy:metadata:play:id_disciplina_instituicao',
            'token' => 'privacy:metadata:play:token',
            'response_format' => 'privacy:metadata:play:response_format',
            'site' => 'privacy:metadata:play:site',
            'site_url' => 'privacy:metadata:play:site_url',
            'support_name' => 'privacy:metadata:play:support_name',
            'support_email' => 'privacy:metadata:play:support_email',
            'id_curso_instituicao' => 'privacy:metadata:play:id_curso_instituicao',
            'idCursoInstituicao' => 'privacy:metadata:play:id_curso_instituicao_listagem',
        ], 'privacy:metadata:play');

        return $items;
    }
}
