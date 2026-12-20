<?php
/**
 * Tests for headstonemint
 */

use PHPUnit\Framework\TestCase;
use Headstonemint\Headstonemint;

class HeadstonemintTest extends TestCase {
    private Headstonemint $instance;

    protected function setUp(): void {
        $this->instance = new Headstonemint(['verbose' => false]);
    }

    public function testCanCreateInstance(): void {
        $this->assertInstanceOf(Headstonemint::class, $this->instance);
    }

    public function testExecuteReturnsSuccess(): void {
        $result = $this->instance->execute();
        $this->assertTrue($result['success']);
        $this->assertArrayHasKey('message', $result);
    }
}
