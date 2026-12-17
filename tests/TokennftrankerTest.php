<?php
/**
 * Tests for TokenNFTRanker
 */

use PHPUnit\Framework\TestCase;
use Tokennftranker\Tokennftranker;

class TokennftrankerTest extends TestCase {
    private Tokennftranker $instance;

    protected function setUp(): void {
        $this->instance = new Tokennftranker(['verbose' => false]);
    }

    public function testCanCreateInstance(): void {
        $this->assertInstanceOf(Tokennftranker::class, $this->instance);
    }

    public function testExecuteReturnsSuccess(): void {
        $result = $this->instance->execute();
        $this->assertTrue($result['success']);
        $this->assertArrayHasKey('message', $result);
    }
}
