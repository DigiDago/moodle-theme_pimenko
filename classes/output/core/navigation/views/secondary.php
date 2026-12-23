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

namespace theme_pimenko\output\core\navigation\views;

use navigation_node;
use theme_config;

/**
 * custom secondary menu
 *
 * @package    theme_pimenko
 * @copyright  Pimenko 2019
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class secondary extends \core\navigation\views\secondary {
    /**
     * Load the standard course secondary navigation, then hide "Participants"
     * for the users not allowed by the theme settings (showparticipantscourse / listuserrole).
     *
     * @param navigation_node|null $rootnode The node where the course navigation nodes should be added into as children.
     *                                       If not explicitly defined, the nodes will be added to the secondary root
     *                                       node by default.
     */
    protected function load_course_navigation(?navigation_node $rootnode = null): void {
        global $USER, $DB;

        parent::load_course_navigation($rootnode);
        $rootnode = $rootnode ?? $this;

        $course = $this->page->course;
        $theme = theme_config::load('pimenko');
        $allowedroles = $theme->settings->listuserrole ?? '';
        $isadmin = is_siteadmin($USER) && !is_role_switched($course->id);
        $allowedtosee = $isadmin;

        if (!$allowedtosee && !empty($theme->settings->showparticipantscourse) && $allowedroles !== '') {
            if (is_role_switched($course->id)) {
                $roles = [$DB->get_record('role', ['id' => $USER->access['rsw'][$this->context->path]])];
            } else {
                $roles = get_user_roles($this->context, $USER->id);
            }
            foreach ($roles as $role) {
                if ($role && strpos($allowedroles, $role->shortname) !== false) {
                    $allowedtosee = true;
                    break;
                }
            }
        }

        if (!$allowedtosee) {
            $rootnode->children->remove('participants');
        }
    }
}
