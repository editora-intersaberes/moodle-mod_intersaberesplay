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
 * Plugin administration settings for Intersaberes Play.
 *
 * @package    mod_intersaberesplay
 * @copyright  2026 Editora Intersaberes
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

if ($ADMIN->fulltree) {
    $integrationurl = new moodle_url('/mod/intersaberesplay/institution.php');
    $tokendescription = get_string('token_desc', 'mod_intersaberesplay') . "\n\n" .
        html_writer::link($integrationurl, get_string('institutionmanagementlink', 'mod_intersaberesplay'), [
            'class' => 'btn btn-outline-primary',
        ]);

    // Token configuration setting.
    $settings->add(new admin_setting_configpasswordunmask(
        'mod_intersaberesplay/token',
        get_string('token', 'mod_intersaberesplay'),
        $tokendescription,
        '' // Default value.
    ));
    $settings->add(new admin_setting_heading(
        'mod_intersaberesplay/institution',
        get_string('institutionmanagement', 'mod_intersaberesplay'),
        html_writer::tag('p', get_string('institutionmanagementdesc', 'mod_intersaberesplay')) .
        html_writer::link(
            new moodle_url('/mod/intersaberesplay/institution.php'),
            get_string('institutionmanagementlink', 'mod_intersaberesplay'),
            ['class' => 'btn btn-outline-primary']
        )
    ));
}
