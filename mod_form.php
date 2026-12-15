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
 * Module form for creating/editing Intersaberes Play instances.
 *
 * @package    mod_intersaberesplay
 * @copyright  2026 Editora Intersaberes
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

require_once($CFG->dirroot . '/course/moodleform_mod.php');

/**
 * Module form class for mod_intersaberesplay.
 *
 * @copyright  2026 Editora Intersaberes
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class mod_intersaberesplay_mod_form extends moodleform_mod {
    /**
     * Define form fields.
     *
     * @return void
     */
    public function definition() {
        global $PAGE;

        $mform = $this->_form;
        $catalog = (new \mod_intersaberesplay\local\institution_service())->get_catalog();
        $catalogvisible = !empty($catalog['courses']) && !empty($catalog['disciplines']);
        $courseoptions = [];
        $disciplines = $catalog['disciplines'] ?? [];
        foreach ($catalog['courses'] ?? [] as $course) {
            $courseoptions[$course['id_curso_instituicao']] = s($course['nome_curso']);
        }
        if (!empty($this->current->curso) && !isset($courseoptions[$this->current->curso])) {
            $courseoptions[$this->current->curso] = !empty($this->current->cursoname) ? s($this->current->cursoname) :
                get_string('savedselection', 'mod_intersaberesplay', $this->current->curso);
        }
        if (!empty($this->current->disciplina)) {
            $found = false;
            foreach ($disciplines as $discipline) {
                if ($discipline['id_disciplina_instituicao'] == $this->current->disciplina) {
                    $found = true;
                    break;
                }
            }
            if (!$found) {
                $disciplines[] = [
                    'id_curso_instituicao' => $this->current->curso ?? 0,
                    'id_disciplina_instituicao' => $this->current->disciplina,
                    'nome_disciplina' => !empty($this->current->disciplinaname) ? $this->current->disciplinaname :
                        get_string('savedselection', 'mod_intersaberesplay', $this->current->disciplina),
                ];
            }
        }

        // Activity name.
        $mform->addElement('text', 'name', get_string('name', 'mod_intersaberesplay'), ['size' => 50]);
        $mform->setType('name', PARAM_TEXT);
        $mform->addRule('name', null, 'required', null, 'client');

        // Standard intro/description field.
        $this->standard_intro_elements();

        if (get_config('mod_intersaberesplay', 'token')) {
            $instruction = html_writer::tag('p', get_string('cataloginstruction', 'mod_intersaberesplay'),
                ['class' => 'text-muted mb-2']);
            $button = html_writer::tag('button',
                get_string($catalog === null ? 'loadcatalog' : 'refreshcatalog', 'mod_intersaberesplay'),
                [
                    'type' => 'button',
                    'id' => 'intersaberesplay-loadcatalog',
                    'class' => 'btn btn-outline-primary',
                    'aria-controls' => 'intersaberesplay-catalogfields',
                    'aria-expanded' => $catalogvisible ? 'true' : 'false',
                ]
            );
            $status = html_writer::tag('div', '', [
                'id' => 'intersaberesplay-catalogstatus',
                'class' => 'small mt-2',
                'role' => 'status',
                'aria-live' => 'polite',
            ]);
            $mform->addElement('static', 'loadcatalog', '', $instruction . $button . $status);
        } else {
            $mform->addElement('static', 'integrationnotice', '', html_writer::div(
                get_string('tokenrequired', 'mod_intersaberesplay'),
                'alert alert-warning mb-0',
                ['role' => 'status']
            ));
        }

        $mform->addElement('hidden', 'catalogvisible', (int)$catalogvisible, ['id' => 'id_catalogvisible']);
        $mform->setType('catalogvisible', PARAM_BOOL);
        $mform->addElement('html', html_writer::start_div('', [
            'id' => 'intersaberesplay-catalogfields',
            'hidden' => $catalogvisible ? null : 'hidden',
            'data-disciplines' => json_encode($disciplines, JSON_INVALID_UTF8_SUBSTITUTE),
        ]));

        // Course selection.
        $mform->addElement(
            'select',
            'curso',
            get_string('curso', 'mod_intersaberesplay'),
            ['' => get_string('select', 'mod_intersaberesplay')] + $courseoptions
        );
        $mform->addRule('curso', null, 'required', null, 'server');
        $mform->setType('curso', PARAM_INT);

        // Discipline selection.
        $disciplineoptions = [];
        foreach ($disciplines as $discipline) {
            $disciplineoptions[$discipline['id_disciplina_instituicao']] = s($discipline['nome_disciplina']);
        }
        $mform->addElement(
            'select',
            'disciplina',
            get_string('disciplina', 'mod_intersaberesplay'),
            ['' => get_string('select', 'mod_intersaberesplay')] + $disciplineoptions
        );
        $mform->addRule('disciplina', null, 'required', null, 'server');
        $mform->setType('disciplina', PARAM_INT);
        $mform->addElement('html', html_writer::end_div());

        // Open in new tab option.
        $mform->addElement(
            'advcheckbox',
            'targetblank',
            get_string('targetblank', 'mod_intersaberesplay'),
            get_string('targetblank_label', 'mod_intersaberesplay'),
            ['group' => 1],
            [0, 1]
        );
        $mform->setDefault('targetblank', 0);
        $mform->setType('targetblank', PARAM_INT);

        // Load AMD JavaScript for dynamic updates.
        $PAGE->requires->js_call_amd('mod_intersaberesplay/filter_disciplines', 'init', [
            (new moodle_url('/mod/intersaberesplay/load_catalog.php'))->out(false),
            $this->_course->id,
            $this->_cm->id ?? 0,
            sesskey(),
            get_string('catalogloading', 'mod_intersaberesplay'),
            get_string('catalogloaded', 'mod_intersaberesplay'),
            get_string('catalogempty', 'mod_intersaberesplay'),
            get_string('catalogrequestfailed', 'mod_intersaberesplay'),
            get_string('refreshcatalog', 'mod_intersaberesplay'),
            get_string('search'),
            get_string('select', 'mod_intersaberesplay'),
        ]);

        // Standard course module elements.
        $this->standard_coursemodule_elements(false);

        // Action buttons.
        $this->add_action_buttons();
    }

    /**
     * Explain missing selections next to the catalog action, even while fields are hidden.
     *
     * @param array $data Submitted values.
     * @param array $files Submitted files.
     * @return array
     */
    public function validation($data, $files) {
        $errors = parent::validation($data, $files);
        if (empty($data['curso']) || empty($data['disciplina'])) {
            $element = get_config('mod_intersaberesplay', 'token') ? 'loadcatalog' : 'integrationnotice';
            $errors[$element] = get_string('catalogselectionrequired', 'mod_intersaberesplay');
        }
        return $errors;
    }
}
