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
 * Helper functions for block_chuck
 *
 * @package    block_chuck
 * @copyright  2026 David Castro
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace block_chuck;

defined('MOODLE_INTERNAL') || die();

/**
 * Helper class for block_chuck
 *
 * @package    block_chuck
 * @copyright  2026 David Castro
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class helper {

    /**
     * Get category from block instance config
     *
     * @param object|null $config Block instance config object
     * @return string|null Category name, or null if not set
     */
    public static function get_category_from_config($config) {
        if (!empty($config) && !empty($config->category)) {
            $category = clean_param($config->category, PARAM_ALPHANUMEXT);
            if (!empty($category)) {
                return $category;
            }
        }
        return null;
    }

    /**
     * Get category from block instance database record
     *
     * @param object|null $blockinstance Block instance database record
     * @return string|null Category name, or null if not set
     */
    public static function get_category_from_block_instance($blockinstance) {
        if ($blockinstance && !empty($blockinstance->configdata)) {
            $config = @unserialize(base64_decode($blockinstance->configdata));
            if (!empty($config->category)) {
                $category = clean_param($config->category, PARAM_ALPHANUMEXT);
                if (!empty($category)) {
                    return $category;
                }
            }
        }
        return null;
    }
}
