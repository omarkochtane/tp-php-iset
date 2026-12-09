<?php
namespace Tests;
use PHPUnit\Framework\TestCase;
use App\Calculator;

class AdditionDoublureTest extends TestCase
{
    public function testAdd()
    {
        $calculator = new Calculator();
        $result = $calculator->add(2, 3);
        $this->assertEquals(5, $result);
    }
}
