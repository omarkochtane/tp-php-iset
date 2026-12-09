<?php
use PHPUnit\Framework\TestCase;

class addmock extends TestCase {
   public function testMock() {
        $m = $this->getMockBuilder(Calc::class)->getMock();

        $m->expects($this->once())
          ->method('add')
          ->with(2, 3)
          ->willReturn(6);

        $r = $m->add(2, 3);
        $this->assertEquals(5, $r);
 }}
?>