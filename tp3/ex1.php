<?php
$materiels = ["PC", "Imprimante", "Scanner", "Clavier", "Souris"];

// Ajouter Webcam
$materiels[] = "Webcam";

echo "<table border='1'>";
echo "<tr><th>Matériel</th></tr>";

foreach ($materiels as $m) {
    echo "<tr><td>$m</td></tr>";
}

echo "</table>";

echo "Nombre total : " . count($materiels);
?>