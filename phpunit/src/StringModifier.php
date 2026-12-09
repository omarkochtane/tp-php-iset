
<?php

namespace App;

class StringModifier
{
    public function modify(string $input): string
    {
        $uppercase = strtoupper($input);
        $modified = str_replace('E', '3', $uppercase);
        return $modified;
    }
}
?>