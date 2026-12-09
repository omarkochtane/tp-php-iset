
<?php
use PHPUnit\Framework\TestCase;


require_once 'app/Addition.php'; 

class AdditionTest extends TestCase {
    public function testAddition() {
        $resultat = addition(10, 5);
        $this->assertEquals(15, $resultat);
    }
}
?>