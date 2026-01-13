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
 * Chuck Norris API client
 *
 * Singleton class for fetching jokes from the Chuck Norris API.
 *
 * @package    block_chuck
 * @copyright  2025
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace block_chuck\api;

defined('MOODLE_INTERNAL') || die();

/**
 * Chuck Norris API client singleton
 *
 * @package    block_chuck
 * @copyright  2025
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class chuck_norris_api {

    /** @var chuck_norris_api|null Singleton instance */
    private static $instance = null;

    /** @var string Base URL for the Chuck Norris API */
    private const API_BASE_URL = 'https://api.chucknorris.io/jokes';

    /** @var int Request timeout in seconds */
    private const REQUEST_TIMEOUT = 10;

    /**
     * Private constructor to prevent direct instantiation
     */
    private function __construct() {
        // Singleton pattern - prevent direct instantiation
    }

    /**
     * Get the singleton instance
     *
     * @return chuck_norris_api The singleton instance
     */
    public static function get_instance() {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    /**
     * Prevent cloning of the instance
     */
    private function __clone() {
        // Prevent cloning
    }

    /**
     * Prevent unserialization of the instance
     */
    public function __wakeup() {
        throw new \Exception("Cannot unserialize singleton");
    }

    /**
     * Get a random joke from the Chuck Norris API
     *
     * @param string|null $category Category name (optional, null for no category)
     * @return stdClass|null Joke object with 'value' and 'icon_url' properties, or null on error
     */
    public function get_random_joke($category = null) {
        $url = self::API_BASE_URL . '/random';

        // Add category parameter only if provided
        if (!empty($category)) {
            $category = clean_param($category, PARAM_ALPHANUMEXT);
            if (!empty($category)) {
                $url .= '?category=' . urlencode($category);
            }
        }

        $curl = curl_init();
        curl_setopt($curl, CURLOPT_URL, $url);
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($curl, CURLOPT_TIMEOUT, self::REQUEST_TIMEOUT);
        curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, true);
        curl_setopt($curl, CURLOPT_FOLLOWLOCATION, true);

        $response = curl_exec($curl);
        $httpcode = curl_getinfo($curl, CURLINFO_HTTP_CODE);
        $error = curl_error($curl);

        if ($error || $httpcode !== 200) {
            debugging('Error fetching Chuck Norris joke: ' . ($error ?: 'HTTP ' . $httpcode));
            return null;
        }

        $data = json_decode($response);
        if (!$data || !isset($data->value)) {
            debugging('Invalid response from Chuck Norris API');
            return null;
        }

        return $data;
    }

    /**
     * Get available categories from the Chuck Norris API
     *
     * @return array List of category names, or empty array on error
     */
    public function get_categories() {
        $url = self::API_BASE_URL . '/categories';

        $curl = curl_init();
        curl_setopt($curl, CURLOPT_URL, $url);
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($curl, CURLOPT_TIMEOUT, self::REQUEST_TIMEOUT);
        curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, true);
        curl_setopt($curl, CURLOPT_FOLLOWLOCATION, true);

        $response = curl_exec($curl);
        $httpcode = curl_getinfo($curl, CURLINFO_HTTP_CODE);
        $error = curl_error($curl);
        curl_close($curl);

        if ($error || $httpcode !== 200) {
            debugging('Error fetching Chuck Norris categories: ' . ($error ?: 'HTTP ' . $httpcode));
            return [];
        }

        $categories = json_decode($response, true);
        if (!is_array($categories)) {
            debugging('Invalid response from Chuck Norris API categories endpoint');
            return [];
        }

        return $categories;
    }
}
