<?php
use PHPUnit\Framework\TestCase;
require_once 'app/Addition.php'; 
class addStub extends TestCase {
  public function testAdd() {
        $s = $this->getMockBuilder(Calc::class)->getMock();
        $s->method('add')->willReturn(100);
        $r = $s->add(4, 6); 
        $this->assertEquals(10, $r);
}}
?>