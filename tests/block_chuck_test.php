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

use block_chuck\api\chuck_norris_api;
use ReflectionClass;

/**
 * Unit tests for block_chuck class.
 *
 * @package    block_chuck
 * @copyright  2026 David Castro
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 *
 * @coversDefaultClass \block_chuck
 */
final class block_chuck_test extends \advanced_testcase {

    /**
     * Set up before class - require block files.
     */
    public static function setUpBeforeClass(): void {
        global $CFG;
        require_once($CFG->dirroot . '/blocks/moodleblock.class.php');
        require_once(__DIR__ . '/../block_chuck.php');
        parent::setUpBeforeClass();
    }

    /**
     * Reset the API singleton instance after each test.
     */
    protected function tearDown(): void {
        // Reset the singleton instance using reflection.
        $reflection = new ReflectionClass(chuck_norris_api::class);
        $property = $reflection->getProperty('instance');
        $property->setAccessible(true);
        $property->setValue(null, null);
        parent::tearDown();
    }

    /**
     * Create a mock API instance and inject it into the singleton.
     *
     * @param object|null $joke Joke object to return, or null for error
     * @return \PHPUnit\Framework\MockObject\MockObject Mock API instance
     */
    protected function create_mock_api($joke = null): \PHPUnit\Framework\MockObject\MockObject {
        $mockapi = $this->getMockBuilder(chuck_norris_api::class)
            ->disableOriginalConstructor()
            ->onlyMethods(['get_random_joke'])
            ->getMock();

        if ($joke !== null) {
            $mockapi->expects($this->once())
                ->method('get_random_joke')
                ->willReturn($joke);
        } else {
            $mockapi->expects($this->once())
                ->method('get_random_joke')
                ->willReturn(null);
        }

        // Inject the mock into the singleton using reflection.
        $reflection = new ReflectionClass(chuck_norris_api::class);
        $property = $reflection->getProperty('instance');
        $property->setAccessible(true);
        $property->setValue(null, $mockapi);

        return $mockapi;
    }

    /**
     * Test block initialization.
     *
     * @covers ::init
     */
    public function test_init(): void {
        $this->resetAfterTest();
        $block = new \block_chuck();
        $block->init();
        $this->assertNotEmpty($block->title);
    }

    /**
     * Test applicable_formats.
     *
     * @covers ::applicable_formats
     */
    public function test_applicable_formats(): void {
        $this->resetAfterTest();
        $block = new \block_chuck();
        $formats = $block->applicable_formats();
        $this->assertIsArray($formats);
        $this->assertTrue($formats['all']);
    }

    /**
     * Test instance_allow_multiple.
     *
     * @covers ::instance_allow_multiple
     */
    public function test_instance_allow_multiple(): void {
        $this->resetAfterTest();
        $block = new \block_chuck();
        $this->assertTrue($block->instance_allow_multiple());
    }

    /**
     * Test has_config.
     *
     * @covers ::has_config
     */
    public function test_has_config(): void {
        $this->resetAfterTest();
        $block = new \block_chuck();
        $this->assertFalse($block->has_config());
    }

    /**
     * Test get_content with successful joke fetch.
     *
     * @covers ::get_content
     */
    public function test_get_content_success(): void {
        global $OUTPUT;
        $this->resetAfterTest();

        $joke = (object)[
            'value' => 'Chuck Norris can divide by zero.',
            'icon_url' => 'https://example.com/icon.png',
        ];

        $this->create_mock_api($joke);

        $block = new \block_chuck();
        $block->init();
        $content = $block->get_content();

        $this->assertNotNull($content);
        $this->assertIsObject($content);
        $this->assertObjectHasProperty('text', $content);
        $this->assertObjectHasProperty('footer', $content);
        $this->assertStringContainsString('Chuck Norris can divide by zero', $content->text);
        $this->assertStringContainsString('https://example.com/icon.png', $content->text);
    }

    /**
     * Test get_content with API error.
     *
     * @covers ::get_content
     */
    public function test_get_content_api_error(): void {
        global $OUTPUT;
        $this->resetAfterTest();

        $this->create_mock_api(null);

        $block = new \block_chuck();
        $block->init();
        $content = $block->get_content();

        $this->assertNotNull($content);
        $this->assertIsObject($content);
        $this->assertObjectHasProperty('text', $content);
        $this->assertStringContainsString('Error loading joke', $content->text);
    }

    /**
     * Test get_content with category from config.
     *
     * @covers ::get_content
     */
    public function test_get_content_with_category(): void {
        global $OUTPUT;
        $this->resetAfterTest();

        $joke = (object)[
            'value' => 'Chuck Norris can divide by zero.',
            'icon_url' => 'https://example.com/icon.png',
        ];

        $mockapi = $this->getMockBuilder(chuck_norris_api::class)
            ->disableOriginalConstructor()
            ->onlyMethods(['get_random_joke'])
            ->getMock();

        $mockapi->expects($this->once())
            ->method('get_random_joke')
            ->with('dev')
            ->willReturn($joke);

        // Inject the mock into the singleton using reflection.
        $reflection = new ReflectionClass(chuck_norris_api::class);
        $property = $reflection->getProperty('instance');
        $property->setAccessible(true);
        $property->setValue(null, $mockapi);

        $block = new \block_chuck();
        $block->init();
        $block->config = (object)['category' => 'dev'];
        $content = $block->get_content();

        $this->assertNotNull($content);
        $this->assertStringContainsString('Chuck Norris can divide by zero', $content->text);
    }

    /**
     * Test get_content returns cached content on second call.
     *
     * @covers ::get_content
     */
    public function test_get_content_cached(): void {
        global $OUTPUT;
        $this->resetAfterTest();

        $joke = (object)[
            'value' => 'Chuck Norris can divide by zero.',
            'icon_url' => 'https://example.com/icon.png',
        ];

        $mockapi = $this->getMockBuilder(chuck_norris_api::class)
            ->disableOriginalConstructor()
            ->onlyMethods(['get_random_joke'])
            ->getMock();

        // Should only be called once due to caching.
        $mockapi->expects($this->once())
            ->method('get_random_joke')
            ->willReturn($joke);

        // Inject the mock into the singleton using reflection.
        $reflection = new ReflectionClass(chuck_norris_api::class);
        $property = $reflection->getProperty('instance');
        $property->setAccessible(true);
        $property->setValue(null, $mockapi);

        $block = new \block_chuck();
        $block->init();
        $content1 = $block->get_content();
        $content2 = $block->get_content();

        $this->assertSame($content1, $content2);
    }

    /**
     * Test get_content with joke without icon_url.
     *
     * @covers ::get_content
     */
    public function test_get_content_no_icon(): void {
        global $OUTPUT;
        $this->resetAfterTest();

        $joke = (object)[
            'value' => 'Chuck Norris can divide by zero.',
        ];

        $this->create_mock_api($joke);

        $block = new \block_chuck();
        $block->init();
        $content = $block->get_content();

        $this->assertNotNull($content);
        $this->assertStringContainsString('Chuck Norris can divide by zero', $content->text);
    }
}
