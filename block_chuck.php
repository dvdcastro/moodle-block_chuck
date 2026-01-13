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
 * Chuck Norris Jokes Block
 *
 * This block displays random Chuck Norris jokes from the Chuck Norris API.
 * The block is available on web and mobile app.
 *
 * @package    block_chuck
 * @copyright  2026 David Castro
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

require_once(__DIR__ . '/classes/api/chuck_norris_api.php');
require_once(__DIR__ . '/classes/helper.php');

use block_chuck\api\chuck_norris_api;
use block_chuck\helper;

class block_chuck extends block_base {

    /**
     * Initialize the block
     */
    public function init() {
        $this->title = get_string('pluginname', 'block_chuck');
    }

    /**
     * Block can be added to all page types
     */
    public function applicable_formats() {
        return ['all' => true];
    }

    /**
     * Allow multiple instances
     */
    public function instance_allow_multiple() {
        return true;
    }

    /**
     * Has configuration
     */
    public function has_config() {
        return false;
    }

    /**
     * Get block content
     */
    public function get_content() {
        global $OUTPUT;

        if ($this->content !== null) {
            return $this->content;
        }

        $this->content = new stdClass();
        $this->content->footer = '';

        // Get category from config
        $category = helper::get_category_from_config($this->config);

        // Fetch a random joke using the API singleton
        $api = chuck_norris_api::get_instance();
        $joke = $api->get_random_joke($category);

        if ($joke) {
            $data = [
                'joke' => $joke->value,
                'icon' => $joke->icon_url ?? '',
            ];

            $this->content->text = $OUTPUT->render_from_template('block_chuck/joke', $data);
        } else {
            $this->content->text = html_writer::div(
                get_string('errorloadingjoke', 'block_chuck'),
                'alert alert-warning'
            );
        }

        return $this->content;
    }
}
