<?php
use PHPUnit\Framework\TestCase;
require_once __DIR__ . '/../app/cont.php';  


class conttest extends TestCase 

{

    public function testSearchWithExistingWord()
    {        $result = search("hel", "Hello world");
        $this->assertTrue($result);
    }    }   
?>