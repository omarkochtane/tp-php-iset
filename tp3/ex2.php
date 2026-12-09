<?php
$etudiant = [
    "nom" => "Ben Ali",
    "prenom" => "Sami",
    "age" => 20,
    "filiere" => "L2-MDW"
];


$etudiant["age"] = $etudiant["age"] + 1;
$etudiant["email"] = "sami@exemple.com";


echo "<table border='1' cellpadding='8' cellspacing='0'>";
echo "<tr>
        <th>Clé</th>
        <th>Valeur</th>
      </tr>";

foreach ($etudiant as $cle => $valeur) {
    echo "<tr>";
    echo "<td>" . $cle . "</td>";
    echo "<td>" . $valeur . "</td>";
    echo "</tr>";
}

echo "</table>";
?>