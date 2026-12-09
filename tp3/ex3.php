<?php

$notes = [9, 12, 15, 8, 17, 14, 10];

echo "<h3>Tableau initial :</h3>";
echo "<table border='1'>";
echo "<tr><th>Index</th><th>Note</th></tr>";

for ($i = 0; $i < count($notes); $i++) {
    echo "<tr>";
    echo "<td>$i</td>";
    echo "<td>$notes[$i]</td>";
    echo "</tr>";
}
echo "</table>";


$min = min($notes);
$cle = array_search($min, $notes);
unset($notes[$cle]);


$notes = array_values($notes);


sort($notes);

echo "<h3>Tableau final :</h3>";
echo "<table border='1'>";
echo "<tr><th>Index</th><th>Note</th></tr>";

for ($i = 0; $i < count($notes); $i++) {
    echo "<tr>";
    echo "<td>$i</td>";
    echo "<td>$notes[$i]</td>";
    echo "</tr>";
}
echo "</table>";

?>