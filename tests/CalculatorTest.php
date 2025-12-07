<?php

namespace Tests;

use PHPUnit\Framework\TestCase;
use App\Calculator;

class CalculatorTest extends TestCase
{
    private Calculator $calculator;

    protected function setUp(): void
    {
        $this->calculator = new Calculator();
    }

    protected function tearDown(): void
    {
        $this->calculator->clearHistory();
    }

    public function testAddPositiveIntegers(): void
    {
        $result = $this->calculator->add(5, 3);
        $this->assertEquals(8, $result);
        $this->assertIsInt($result);
    }

    public function testAddNegativeIntegers(): void
    {
        $result = $this->calculator->add(-5, -3);
        $this->assertEquals(-8, $result);
    }

    public function testAddPositiveAndNegative(): void
    {
        $result = $this->calculator->add(10, -5);
        $this->assertEquals(5, $result);
    }

    public function testAddWithZero(): void
    {
        $result = $this->calculator->add(7, 0);
        $this->assertEquals(7, $result);
        
        $result2 = $this->calculator->add(0, 7);
        $this->assertEquals(7, $result2);
        
        $result3 = $this->calculator->add(0, 0);
        $this->assertEquals(0, $result3);
    }

    public function testAddFloats(): void
    {
        $result = $this->calculator->add(2.5, 3.7);
        $this->assertEquals(6.2, $result, '', 0.0001);
        $this->assertIsFloat($result);
    }

    public function testAddLargeNumbers(): void
    {
        $result = $this->calculator->add(999999999, 1);
        $this->assertEquals(1000000000, $result);
    }

    public function testAddSmallNumbers(): void
    {
        $result = $this->calculator->add(0.0001, 0.0002);
        $this->assertEqualsWithDelta(0.0003, $result, 0.000001);
    }

    public function testHistoryAfterAdd(): void
    {
        $this->calculator->add(5, 3);
        $history = $this->calculator->getHistory();
        
        $this->assertCount(1, $history);
        $this->assertEquals('add', $history[0]['operation']);
        $this->assertEquals(5, $history[0]['operand1']);
        $this->assertEquals(3, $history[0]['operand2']);
        $this->assertEquals(8, $history[0]['result']);
        $this->assertArrayHasKey('timestamp', $history[0]);
    }

    public function testMultipleOperationsHistory(): void
    {
        $this->calculator->add(1, 2);
        $this->calculator->add(3, 4);
        $this->calculator->add(5, 6);
        
        $history = $this->calculator->getHistory();
        
        $this->assertCount(3, $history);
        $this->assertEquals(3, $history[0]['result']);
        $this->assertEquals(7, $history[1]['result']);
        $this->assertEquals(11, $history[2]['result']);
    }

    public function testEmptyHistory(): void
    {
        $history = $this->calculator->getHistory();
        
        $this->assertIsArray($history);
        $this->assertCount(0, $history);
        $this->assertEmpty($history);
    }

    public function testClearHistory(): void
    {
        $this->calculator->add(1, 2);
        $this->calculator->add(3, 4);
        
        $this->assertCount(2, $this->calculator->getHistory());
        
        $this->calculator->clearHistory();
        
        $this->assertCount(0, $this->calculator->getHistory());
        $this->assertEmpty($this->calculator->getHistory());
    }

    public function testClearEmptyHistory(): void
    {
        $this->calculator->clearHistory();
        $this->assertCount(0, $this->calculator->getHistory());
    }

    public function testAddReturnsIntegerForIntegers(): void
    {
        $result = $this->calculator->add(2, 3);
        $this->assertIsInt($result);
    }

    public function testAddReturnsFloatForFloats(): void
    {
        $result = $this->calculator->add(2.5, 3.5);
        $this->assertIsFloat($result);
    }

    public function testHistoryRecordStructure(): void
    {
        $this->calculator->add(10, 20);
        $history = $this->calculator->getHistory();
        
        $record = $history[0];
        
        $this->assertArrayHasKey('operation', $record);
        $this->assertArrayHasKey('operand1', $record);
        $this->assertArrayHasKey('operand2', $record);
        $this->assertArrayHasKey('result', $record);
        $this->assertArrayHasKey('timestamp', $record);
    }

    public function testHistoryContainsCorrectResult(): void
    {
        $result = $this->calculator->add(15, 25);
        $history = $this->calculator->getHistory();
        
        $this->assertEquals($result, $history[0]['result']);
    }

    public function testAddWithMaxIntValues(): void
    {
        $result = $this->calculator->add(PHP_INT_MAX, 0);
        $this->assertEquals(PHP_INT_MAX, $result);
    }
}
