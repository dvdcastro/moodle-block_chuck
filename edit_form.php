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
 * Form for editing Chuck Norris Jokes block instances.
 *
 * @package    block_chuck
 * @copyright  2026 David Castro
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

require_once($CFG->dirroot . '/blocks/edit_form.php');
require_once($CFG->dirroot . '/blocks/chuck/classes/api/chuck_norris_api.php');

use block_chuck\api\chuck_norris_api;

/**
 * Form for editing Chuck Norris Jokes block instances.
 */
class block_chuck_edit_form extends block_edit_form {
    /**
     * Define the form
     *
     * @param object $mform Form object
     */
    protected function specific_definition($mform) {
        // Header.
        $mform->addElement('header', 'configheader', get_string('blocksettings', 'block'));

        // Category autocomplete - get categories from API singleton.
        $api = chuck_norris_api::get_instance();
        $categories = $api->get_categories();
        $categoryoptions = [];
        foreach ($categories as $category) {
            $categoryoptions[$category] = ucfirst($category);
        }

        $mform->addElement('autocomplete', 'config_category', get_string('configcategory', 'block_chuck'), $categoryoptions);
        $mform->setType('config_category', PARAM_ALPHANUMEXT);
        $mform->addHelpButton('config_category', 'configcategory', 'block_chuck');
        // No default category - if not selected, jokes will be fetched without category filter.
    }
}
