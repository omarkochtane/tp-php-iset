<?php

/* 
 * Click nbfs://nbhost/SystemFileSystem/Templates/Licenses/license-default.txt to change this license
 * Click nbfs://nbhost/SystemFileSystem/Templates/Scripting/EmptyPHP.php to edit this template
 */

use PHPUnit\Framework\TestCase;
use App\MultiplicationTable;

class MultiplicationTableTest extends TestCase {
    public function testDisplayTable() {
        $table = new MultiplicationTable();
        
        
        $expected = "1\t2\t3\t4\t5\t\n" .
                    "2\t4\t6\t8\t10\t\n" .
                    "3\t6\t9\t12\t15\t\n" .
                    "4\t8\t12\t16\t20\t\n" .
                    "5\t10\t15\t20\t25\t\n";

        ob_start(); 
        $table->display();
        $output = ob_get_clean();

        $this->assertEquals($expected, $output); 
    }
}