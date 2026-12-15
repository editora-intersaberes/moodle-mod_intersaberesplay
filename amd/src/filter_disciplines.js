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

define('mod_intersaberesplay/filter_disciplines', ['core/form-autocomplete', 'core/notification'],
        function(Autocomplete, Notification) {
    'use strict';

    return {
        init: function(url, courseid, cmid, sesskey, loading, loaded, empty, error, refresh, search, noSelection) {
            let courseSelect = document.getElementById('id_curso');
            let disciplineSelect = document.getElementById('id_disciplina');
            const button = document.getElementById('intersaberesplay-loadcatalog');
            const status = document.getElementById('intersaberesplay-catalogstatus');
            const fields = document.getElementById('intersaberesplay-catalogfields');
            const visibility = document.getElementById('id_catalogvisible');
            if (!courseSelect || !disciplineSelect) {
                return;
            }
            let disciplines = JSON.parse(fields.dataset.disciplines);

            const createWidget = function(select) {
                const container = document.createElement('div');
                select.before(container);
                container.append(select);
                return {
                    container: container,
                    template: select.cloneNode(false),
                    label: document.querySelector('label[for="' + select.id + '"]'),
                };
            };
            const courseWidget = createWidget(courseSelect);
            const disciplineWidget = createWidget(disciplineSelect);

            // Core has no refresh API: replace only our widget when its options change.
            const renderWidget = function(widget, select) {
                const replacement = widget.template.cloneNode(false);
                Array.from(select.options).forEach(option => replacement.add(option.cloneNode(true)));
                replacement.value = select.value;
                widget.container.replaceChildren(replacement);
                if (widget.label) {
                    widget.label.htmlFor = replacement.id;
                }
                return replacement;
            };
            const normalizeEmptyOptions = function(select) {
                const current = select.value;
                Array.from(select.options).filter(option => option.value === '').forEach(option => {
                    option.remove();
                });
                // Keep one empty option only when it represents the current selection.
                if (current === '') {
                    select.add(new Option('', '', false, true), 0);
                }
                select.value = current;
            };
            const enhance = async function(select) {
                normalizeEmptyOptions(select);
                await Autocomplete.enhance('#' + select.id, false, false, search, false, true, noSelection);
                normalizeEmptyOptions(select);
            };

            const updateDisciplines = function() {
                const current = disciplineSelect.value;
                disciplineSelect.replaceChildren(new Option('', ''));
                disciplines.forEach(function(discipline) {
                    if (String(discipline.id_curso_instituicao) === courseSelect.value) {
                        disciplineSelect.add(new Option(discipline.nome_disciplina, discipline.id_disciplina_instituicao));
                    }
                });
                disciplineSelect.value = Array.from(disciplineSelect.options).some(option => option.value === current) ?
                    current : '';
            };

            updateDisciplines();
            let updating = Promise.all([enhance(courseSelect), enhance(disciplineSelect)]).catch(Notification.exception);
            courseWidget.container.addEventListener('change', function(event) {
                if (event.target !== courseSelect) {
                    return;
                }
                normalizeEmptyOptions(courseSelect);
                updating = updating.then(function() {
                    updateDisciplines();
                    disciplineSelect = renderWidget(disciplineWidget, disciplineSelect);
                    return enhance(disciplineSelect);
                }).catch(Notification.exception);
            });
            disciplineWidget.container.addEventListener('change', function(event) {
                if (event.target === disciplineSelect) {
                    normalizeEmptyOptions(disciplineSelect);
                }
            });
            if (!button || !status) {
                return;
            }
            if (fields && visibility && visibility.value === '1') {
                fields.hidden = false;
                button.setAttribute('aria-expanded', 'true');
            }
            button.addEventListener('click', async function() {
                button.disabled = true;
                status.classList.remove('text-success', 'text-danger');
                status.classList.add('text-muted');
                status.textContent = loading;
                button.setAttribute('aria-busy', 'true');
                try {
                    await updating;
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
                    if (!catalog.courses.length || !catalog.disciplines.length) {
                        status.classList.remove('text-muted');
                        status.classList.add('text-danger');
                        status.textContent = empty;
                        return;
                    }
                    updating = updating.then(async function() {
                        const current = courseSelect.value;
                        const placeholder = new Option(noSelection, '');
                        courseSelect.replaceChildren(placeholder);
                        catalog.courses.forEach(function(course) {
                            courseSelect.add(new Option(course.nome_curso, course.id_curso_instituicao));
                        });
                        courseSelect.value = Array.from(courseSelect.options).some(option => option.value === current) ?
                            current : '';
                        disciplines = catalog.disciplines;
                        updateDisciplines();
                        courseSelect = renderWidget(courseWidget, courseSelect);
                        disciplineSelect = renderWidget(disciplineWidget, disciplineSelect);
                        await Promise.all([enhance(courseSelect), enhance(disciplineSelect)]);
                    });
                    await updating;
                    if (fields && visibility) {
                        fields.hidden = false;
                        visibility.value = '1';
                        button.setAttribute('aria-expanded', 'true');
                    }
                    status.classList.remove('text-muted');
                    status.classList.add('text-success');
                    status.textContent = loaded;
                    button.textContent = refresh;
                } catch (exception) {
                    updating = Promise.resolve();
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
