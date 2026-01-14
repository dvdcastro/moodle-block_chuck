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

namespace block_chuck\output;

use block_chuck\api\chuck_norris_api;
use ReflectionClass;

/**
 * Unit tests for block_chuck\output\mobile class.
 *
 * @package    block_chuck
 * @copyright  2026 David Castro
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 *
 * @coversDefaultClass \block_chuck\output\mobile
 */
final class mobile_test extends \advanced_testcase {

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
     * Test mobile_get_content with successful joke fetch.
     *
     * @covers ::mobile_get_content
     */
    public function test_mobile_get_content_success(): void {
        global $OUTPUT, $DB;
        $this->resetAfterTest();

        $joke = (object)[
            'value' => 'Chuck Norris can divide by zero.',
            'icon_url' => 'https://example.com/icon.png',
        ];

        $this->create_mock_api($joke);

        $args = [];
        $result = mobile::mobile_get_content($args);

        $this->assertIsArray($result);
        $this->assertArrayHasKey('templates', $result);
        $this->assertArrayHasKey('javascript', $result);
        $this->assertArrayHasKey('otherdata', $result);
        $this->assertArrayHasKey('files', $result);
        $this->assertCount(1, $result['templates']);
        $this->assertEquals('main', $result['templates'][0]['id']);
        $this->assertStringContainsString('Chuck Norris can divide by zero', $result['templates'][0]['html']);
        $this->assertStringContainsString('https://example.com/icon.png', $result['templates'][0]['html']);
    }

    /**
     * Test mobile_get_content with API error.
     *
     * @covers ::mobile_get_content
     */
    public function test_mobile_get_content_api_error(): void {
        global $OUTPUT;
        $this->resetAfterTest();

        $this->create_mock_api(null);

        $args = [];
        $result = mobile::mobile_get_content($args);

        $this->assertIsArray($result);
        $this->assertArrayHasKey('templates', $result);
        $this->assertCount(1, $result['templates']);
        $this->assertStringContainsString('Error loading joke', $result['templates'][0]['html']);
    }

    /**
     * Test mobile_get_content with category from block instance.
     *
     * @covers ::mobile_get_content
     */
    public function test_mobile_get_content_with_category(): void {
        global $OUTPUT, $DB;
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

        // Create a block instance with category config.
        $course = $this->getDataGenerator()->create_course();
        $config = (object)['category' => 'dev'];
        $configdata = base64_encode(serialize($config));
        $blockinstance = (object)[
            'id' => 1,
            'blockname' => 'chuck',
            'parentcontextid' => \context_course::instance($course->id)->id,
            'showinsubcontexts' => 0,
            'requiredbytheme' => 0,
            'pagetypepattern' => '*',
            'subpagepattern' => null,
            'defaultregion' => 'side-pre',
            'defaultweight' => 0,
            'configdata' => $configdata,
            'timecreated' => time(),
            'timemodified' => time(),
        ];
        $blockinstance->id = $DB->insert_record('block_instances', $blockinstance);

        $args = ['blockinstanceid' => $blockinstance->id];
        $result = mobile::mobile_get_content($args);

        $this->assertIsArray($result);
        $this->assertStringContainsString('Chuck Norris can divide by zero', $result['templates'][0]['html']);
    }

    /**
     * Test mobile_get_content with invalid block instance ID.
     *
     * @covers ::mobile_get_content
     */
    public function test_mobile_get_content_invalid_block_instance(): void {
        global $OUTPUT;
        $this->resetAfterTest();

        $joke = (object)[
            'value' => 'Chuck Norris can divide by zero.',
            'icon_url' => 'https://example.com/icon.png',
        ];

        $this->create_mock_api($joke);

        $args = ['blockinstanceid' => 99999];
        $result = mobile::mobile_get_content($args);

        $this->assertIsArray($result);
        // Should still work, just without category
        $this->assertStringContainsString('Chuck Norris can divide by zero', $result['templates'][0]['html']);
    }

    /**
     * Test mobile_get_content with joke without icon_url.
     *
     * @covers ::mobile_get_content
     */
    public function test_mobile_get_content_no_icon(): void {
        global $OUTPUT;
        $this->resetAfterTest();

        $joke = (object)[
            'value' => 'Chuck Norris can divide by zero.',
        ];

        $this->create_mock_api($joke);

        $args = [];
        $result = mobile::mobile_get_content($args);

        $this->assertIsArray($result);
        $this->assertStringContainsString('Chuck Norris can divide by zero', $result['templates'][0]['html']);
    }
}
