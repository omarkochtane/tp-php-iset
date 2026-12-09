<?php


$classe = [
    ["Ali", 14, 12, 13],
    ["Sami", 10, 9, 11],
    ["Amira", 16, 15, 14],
    ["Youssef", 8, 10, 9]
];

$admis = 0;
$ajourne = 0;

echo "<h3>Liste des étudiants :</h3>";

foreach ($classe as $etudiant) {

    $nom = $etudiant[0];
    $note1 = $etudiant[1];
    $note2 = $etudiant[2];
    $note3 = $etudiant[3];

  
    $moyenne = ($note1 + $note2 + $note3) / 3;

    echo "Nom : " . $nom . "<br>";
    echo "Moyenne : " . $moyenne . "<br>";

  
    if ($moyenne >= 12) {
        echo "Statut : Admis <br><br>";
        $admis++;
    } else {
        echo "Statut : Ajourné <br><br>";
        $ajourne++;
    }
}


echo "<h3>Résultat final :</h3>";
echo "Nombre d'étudiants admis : " . $admis . "<br>";
echo "Nombre d'étudiants ajournés : " . $ajourne;

?>