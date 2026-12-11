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
 * Resize the Play frame using messages from its original origin.
 *
 * @module mod_intersaberesplay/player_resize
 * @copyright 2026 Editora Intersaberes
 * @license http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
define('mod_intersaberesplay/player_resize', [], function() {
    'use strict';

    return {
        init: function(id) {
            const frame = document.getElementById(id);
            const origin = new URL(frame.src).origin;
            const requestHeight = function() {
                frame.contentWindow.postMessage({type: 'intersaberesplay:request-height'}, origin);
            };

            window.addEventListener('message', function(event) {
                if (event.origin !== origin || event.source !== frame.contentWindow || !event.data ||
                        event.data.type !== 'intersaberesplay:height' ||
                        !Number.isFinite(event.data.height) || event.data.height <= 0 ||
                        event.data.height > 100000) {
                    return;
                }
                frame.style.height = Math.ceil(event.data.height) + 'px';
            });
            frame.addEventListener('load', requestHeight);
            requestHeight();
        }
    };
});
