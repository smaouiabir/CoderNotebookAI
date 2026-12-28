<?php
/**
 * Tests for CoderNotebookAI
 */

use PHPUnit\Framework\TestCase;
use Codernotebookai\Codernotebookai;

class CodernotebookaiTest extends TestCase {
    private Codernotebookai $instance;

    protected function setUp(): void {
        $this->instance = new Codernotebookai(['verbose' => false]);
    }

    public function testCanCreateInstance(): void {
        $this->assertInstanceOf(Codernotebookai::class, $this->instance);
    }

    public function testExecuteReturnsSuccess(): void {
        $result = $this->instance->execute();
        $this->assertTrue($result['success']);
        $this->assertArrayHasKey('message', $result);
    }
}
