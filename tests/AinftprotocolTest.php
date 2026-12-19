<?php
/**
 * Tests for AINFTProtocol
 */

use PHPUnit\Framework\TestCase;
use Ainftprotocol\Ainftprotocol;

class AinftprotocolTest extends TestCase {
    private Ainftprotocol $instance;

    protected function setUp(): void {
        $this->instance = new Ainftprotocol(['verbose' => false]);
    }

    public function testCanCreateInstance(): void {
        $this->assertInstanceOf(Ainftprotocol::class, $this->instance);
    }

    public function testExecuteReturnsSuccess(): void {
        $result = $this->instance->execute();
        $this->assertTrue($result['success']);
        $this->assertArrayHasKey('message', $result);
    }
}
