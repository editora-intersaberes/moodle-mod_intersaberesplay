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
 * Administrator actions for the Play institution and catalog.
 *
 * @package    mod_intersaberesplay
 * @copyright  2026 Editora Intersaberes
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

require_once(__DIR__ . '/../../config.php');

require_login();
require_capability('moodle/site:config', context_system::instance());

$url = new moodle_url('/mod/intersaberesplay/institution.php');
$PAGE->set_url($url);
$PAGE->set_context(context_system::instance());
$PAGE->set_pagelayout('admin');
$PAGE->set_title(get_string('institutionmanagement', 'mod_intersaberesplay'));
$PAGE->set_heading(get_string('institutionmanagement', 'mod_intersaberesplay'));

$service = new \mod_intersaberesplay\local\institution_service();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_sesskey();
    $action = required_param('action', PARAM_ALPHA);
    if ($action === 'register') {
        $service->register_demo();
        redirect($url, get_string('demoregistered', 'mod_intersaberesplay'), null,
            \core\output\notification::NOTIFY_SUCCESS);
    } else {
        throw new moodle_exception('invalidrequest', 'error');
    }
}

echo $OUTPUT->header();
echo html_writer::start_div('row');
echo html_writer::start_div('col-lg-8 col-xl-7');
echo html_writer::start_div('card shadow-sm');
echo html_writer::start_div('card-body');
if (!get_config('mod_intersaberesplay', 'token')) {
    echo html_writer::tag('h2', get_string('demotitle', 'mod_intersaberesplay'), ['class' => 'h4 card-title']);
    echo html_writer::tag('p', get_string('demointro', 'mod_intersaberesplay'), ['class' => 'card-text']);
    echo html_writer::start_div('alert alert-info');
    echo html_writer::tag('p', get_string('demodisclosure', 'mod_intersaberesplay'), ['class' => 'mb-0']);
    echo html_writer::end_div();
    echo html_writer::tag('p', get_string('democonfirmation', 'mod_intersaberesplay'), ['class' => 'small text-muted']);
    echo html_writer::start_tag('form', ['method' => 'post', 'action' => $url->out(false)]);
    echo html_writer::empty_tag('input', ['type' => 'hidden', 'name' => 'sesskey', 'value' => sesskey()]);
    echo html_writer::empty_tag('input', ['type' => 'hidden', 'name' => 'action', 'value' => 'register']);
    echo html_writer::tag('button', get_string('registerdemo', 'mod_intersaberesplay'),
        ['type' => 'submit', 'class' => 'btn btn-primary']);
    echo html_writer::end_tag('form');
} else {
    echo html_writer::tag('h2', get_string('integrationready', 'mod_intersaberesplay'), ['class' => 'h4 card-title']);
    echo html_writer::tag('p', get_string('integrationreadydesc', 'mod_intersaberesplay'), ['class' => 'card-text']);
}
echo html_writer::end_div();
echo html_writer::end_div();
echo html_writer::tag('p', html_writer::link(
    new moodle_url('/admin/settings.php', ['section' => 'modsettingintersaberesplay']),
    get_string('backtosettings', 'mod_intersaberesplay')
), ['class' => 'mt-3']);
echo html_writer::end_div();
echo html_writer::end_div();
echo $OUTPUT->footer();
