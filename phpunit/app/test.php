<?php

class AnalyseTexte {
public function compterVoyelles($t) {
$n = 0;
$v = ['a','e','i','o','u','y'];
$s = strtolower($t);
for ($i = 0; $i < strlen($s); $i++) {
 if (in_array($s[$i], $v)){$n++;}
  }
return $n;
}}