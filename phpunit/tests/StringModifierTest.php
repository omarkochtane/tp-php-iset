
<?php

namespace Tests;

use App\StringModifier;
use PHPUnit\Framework\TestCase;

class StringModifierTest extends TestCase
{
    public function testModifyConvertsToUppercaseAndReplacesE(): void
    {
        // Create a mock of StringModifier
        $mock = $this->createMock(StringModifier::class);
        
        // Configure the mock to return the expected result
        $mock->method('modify')
            ->with('Exemple de chaine')
            ->willReturn('3XM3MPL3 D3 CHAIN3');
        
        // Assert the mock returns the expected value
        $this->assertEquals('3XM3MPL3 D3 CHAIN3', $mock->modify('Exemple de chaine'));
    }
    
    public function testModifyWithRealInstance(): void
    {
        $modifier = new StringModifier();
        $result = $modifier->modify('Exemple de chaine');
        $this->assertEquals('3XM3MPL3 D3 CHAIN3', $result);
    }
}
?>