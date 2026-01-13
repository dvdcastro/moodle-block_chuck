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
 * Mobile output class for Chuck Norris Jokes Block
 *
 * @package    block_chuck
 * @copyright  2026 David Castro
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace block_chuck\output;

defined('MOODLE_INTERNAL') || die();

require_once($CFG->dirroot . '/blocks/chuck/classes/api/chuck_norris_api.php');
require_once($CFG->dirroot . '/blocks/chuck/classes/helper.php');

use block_chuck\api\chuck_norris_api;
use block_chuck\helper;

/**
 * Mobile output class for Chuck Norris Jokes Block
 *
 * @copyright  2026 David Castro
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class mobile {

    /**
     * Returns the content to be displayed in the mobile app.
     *
     * @param  array $args Arguments from tool_mobile_get_content WS
     * @return array HTML, javascript and otherdata
     */
    public static function mobile_get_content($args) {
        global $OUTPUT, $DB;

        // Get category from block instance config if available
        // The mobile app framework may pass blockinstanceid in args
        $category = null;

        if (isset($args['blockinstanceid'])) {
            $blockinstanceid = (int)$args['blockinstanceid'];
            $blockinstance = $DB->get_record('block_instances', ['id' => $blockinstanceid], '*', IGNORE_MISSING);
            $category = helper::get_category_from_block_instance($blockinstance);
        }

        // Fetch a random joke using the API singleton
        $api = chuck_norris_api::get_instance();
        $joke = $api->get_random_joke($category);

        $data = [
            'joke' => $joke ? $joke->value : get_string('errorloadingjoke', 'block_chuck'),
            'icon_url' => $joke ? ($joke->icon_url ?? '') : '',
            'has_error' => !$joke,
        ];

        return [
            'templates' => [
                [
                    'id' => 'main',
                    'html' => $OUTPUT->render_from_template('block_chuck/mobile', $data),
                ],
            ],
            'javascript' => '',
            'otherdata' => [],
            'files' => [],
        ];
    }
}
