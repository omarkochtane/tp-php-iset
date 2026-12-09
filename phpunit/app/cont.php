<?php

function search($word, $string) {
    $word = strtolower($word);
    $string = strtolower($string);
    $position = strpos($string, $word);
    if ($position  !== -1) {
        return true;
    }
    return false;
}
?>