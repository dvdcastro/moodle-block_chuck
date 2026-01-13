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

namespace block_chuck;

/**
 * Unit tests for block_chuck helper class.
 *
 * @package    block_chuck
 * @copyright  2026 David Castro
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 *
 * @coversDefaultClass \block_chuck\helper
 */
final class helper_test extends \advanced_testcase {

    /**
     * Test get_category_from_config with valid category.
     *
     * @covers ::get_category_from_config
     */
    public function test_get_category_from_config_valid(): void {
        $config = (object)['category' => 'dev'];
        $result = helper::get_category_from_config($config);
        $this->assertEquals('dev', $result);
    }

    /**
     * Test get_category_from_config with null config.
     *
     * @covers ::get_category_from_config
     */
    public function test_get_category_from_config_null(): void {
        $result = helper::get_category_from_config(null);
        $this->assertNull($result);
    }

    /**
     * Test get_category_from_config with empty config.
     *
     * @covers ::get_category_from_config
     */
    public function test_get_category_from_config_empty(): void {
        $config = (object)[];
        $result = helper::get_category_from_config($config);
        $this->assertNull($result);
    }

    /**
     * Test get_category_from_config with empty category.
     *
     * @covers ::get_category_from_config
     */
    public function test_get_category_from_config_empty_category(): void {
        $config = (object)['category' => ''];
        $result = helper::get_category_from_config($config);
        $this->assertNull($result);
    }

    /**
     * Test get_category_from_config with invalid characters (sanitized).
     *
     * @covers ::get_category_from_config
     */
    public function test_get_category_from_config_invalid_chars(): void {
        $config = (object)['category' => 'dev<script>alert("xss")</script>'];
        $result = helper::get_category_from_config($config);
        // Should be sanitized to alphanumeric + underscore/extended
        $this->assertNotEquals('dev<script>alert("xss")</script>', $result);
        $this->assertMatchesRegularExpression('/^[a-zA-Z0-9_]+$/', $result);
    }

    /**
     * Test get_category_from_block_instance with valid configdata.
     *
     * @covers ::get_category_from_block_instance
     */
    public function test_get_category_from_block_instance_valid(): void {
        $config = (object)['category' => 'dev'];
        $configdata = base64_encode(serialize($config));
        $blockinstance = (object)['configdata' => $configdata];
        $result = helper::get_category_from_block_instance($blockinstance);
        $this->assertEquals('dev', $result);
    }

    /**
     * Test get_category_from_block_instance with null blockinstance.
     *
     * @covers ::get_category_from_block_instance
     */
    public function test_get_category_from_block_instance_null(): void {
        $result = helper::get_category_from_block_instance(null);
        $this->assertNull($result);
    }

    /**
     * Test get_category_from_block_instance with empty configdata.
     *
     * @covers ::get_category_from_block_instance
     */
    public function test_get_category_from_block_instance_empty_configdata(): void {
        $blockinstance = (object)['configdata' => ''];
        $result = helper::get_category_from_block_instance($blockinstance);
        $this->assertNull($result);
    }

    /**
     * Test get_category_from_block_instance with configdata without category.
     *
     * @covers ::get_category_from_block_instance
     */
    public function test_get_category_from_block_instance_no_category(): void {
        $config = (object)[];
        $configdata = base64_encode(serialize($config));
        $blockinstance = (object)['configdata' => $configdata];
        $result = helper::get_category_from_block_instance($blockinstance);
        $this->assertNull($result);
    }

    /**
     * Test get_category_from_block_instance with invalid configdata.
     *
     * @covers ::get_category_from_block_instance
     */
    public function test_get_category_from_block_instance_invalid_configdata(): void {
        $blockinstance = (object)['configdata' => 'invalid_base64_data!!!'];
        $result = helper::get_category_from_block_instance($blockinstance);
        // Should handle gracefully and return null
        $this->assertNull($result);
    }
}
