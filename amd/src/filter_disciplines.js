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
 * Load and filter the Play catalog when requested by the activity editor.
 *
 * @module mod_intersaberesplay/filter_disciplines
 * @copyright 2026 Editora Intersaberes
 * @license http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

define('mod_intersaberesplay/filter_disciplines', [], function() {
    'use strict';

    return {
        init: function(disciplines, url, courseid, cmid, sesskey, loading, loaded, empty, error, refresh) {
            const courseSelect = document.getElementById('id_curso');
            const disciplineSelect = document.getElementById('id_disciplina');
            const button = document.getElementById('intersaberesplay-loadcatalog');
            const status = document.getElementById('intersaberesplay-catalogstatus');
            if (!courseSelect || !disciplineSelect) {
                return;
            }

            const updateDisciplines = function() {
                const current = disciplineSelect.value;
                const placeholder = disciplineSelect.options[0].cloneNode(true);
                disciplineSelect.replaceChildren(placeholder);
                disciplines.forEach(function(discipline) {
                    if (String(discipline.id_curso_instituicao) === courseSelect.value) {
                        disciplineSelect.add(new Option(discipline.nome_disciplina, discipline.id_disciplina_instituicao));
                    }
                });
                disciplineSelect.value = Array.from(disciplineSelect.options).some(option => option.value === current) ?
                    current : '';
            };

            courseSelect.addEventListener('change', updateDisciplines);
            updateDisciplines();
            if (!button || !status) {
                return;
            }
            button.addEventListener('click', async function() {
                button.disabled = true;
                status.classList.remove('text-success', 'text-danger');
                status.classList.add('text-muted');
                status.textContent = loading;
                button.setAttribute('aria-busy', 'true');
                try {
                    const response = await fetch(url, {
                        method: 'POST',
                        credentials: 'same-origin',
                        headers: {'Content-Type': 'application/x-www-form-urlencoded'},
                        body: new URLSearchParams({courseid: courseid, cmid: cmid, sesskey: sesskey}),
                    });
                    if (!response.ok) {
                        throw new Error('Catalog request failed');
                    }
                    const catalog = await response.json();
                    if (!Array.isArray(catalog.courses) || !Array.isArray(catalog.disciplines)) {
                        throw new Error('Invalid catalog response');
                    }
                    const current = courseSelect.value;
                    const placeholder = courseSelect.options[0].cloneNode(true);
                    courseSelect.replaceChildren(placeholder);
                    catalog.courses.forEach(function(course) {
                        courseSelect.add(new Option(course.nome_curso, course.id_curso_instituicao));
                    });
                    courseSelect.value = Array.from(courseSelect.options).some(option => option.value === current) ? current : '';
                    disciplines = catalog.disciplines;
                    updateDisciplines();
                    const hasContent = catalog.courses.length && catalog.disciplines.length;
                    status.classList.remove('text-muted');
                    status.classList.add(hasContent ? 'text-success' : 'text-danger');
                    status.textContent = hasContent ? loaded : empty;
                    button.textContent = refresh;
                } catch (exception) {
                    status.classList.remove('text-muted');
                    status.classList.add('text-danger');
                    status.textContent = error;
                } finally {
                    button.disabled = false;
                    button.removeAttribute('aria-busy');
                }
            });
        },
    };
});
