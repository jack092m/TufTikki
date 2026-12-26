<?php
/**
 * Tests for TufTikki
 */

use PHPUnit\Framework\TestCase;
use Tuftikki\Tuftikki;

class TuftikkiTest extends TestCase {
    private Tuftikki $instance;

    protected function setUp(): void {
        $this->instance = new Tuftikki(['verbose' => false]);
    }

    public function testCanCreateInstance(): void {
        $this->assertInstanceOf(Tuftikki::class, $this->instance);
    }

    public function testExecuteReturnsSuccess(): void {
        $result = $this->instance->execute();
        $this->assertTrue($result['success']);
        $this->assertArrayHasKey('message', $result);
    }
}
