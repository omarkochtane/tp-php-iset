<?php
use PHPUnit\Framework\TestCase;
require_once 'app/test.php';
class testtest extends TestCase {
  public function testCompterVoyelles() {
 $a = new AnalyseTexte();    
$this->assertEquals(3, $a->compterVoyelles("bonjour"));
$this->assertEquals(0, $a->compterVoyelles("PHP"));
$this->assertEquals(2, $a->compterVoyelles("OMAR"));
    }
}