<?php

echo "Date actuelle : ";
echo date("d/m/Y H:i:s");

echo "<br><br>";

echo "Timestamp actuel : ";
echo time();

echo "<br><br>";

$event = mktime(18,0,0,12,25,2026);

echo "L'evenement aura lieu le : ";
echo date("d/m/Y H:i:s", $event);

?>