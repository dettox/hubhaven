<?php
/**
 * Tests for hubhaven
 */

use PHPUnit\Framework\TestCase;
use Hubhaven\Hubhaven;

class HubhavenTest extends TestCase {
    private Hubhaven $instance;

    protected function setUp(): void {
        $this->instance = new Hubhaven(['verbose' => false]);
    }

    public function testCanCreateInstance(): void {
        $this->assertInstanceOf(Hubhaven::class, $this->instance);
    }

    public function testExecuteReturnsSuccess(): void {
        $result = $this->instance->execute();
        $this->assertTrue($result['success']);
        $this->assertArrayHasKey('message', $result);
    }
}
