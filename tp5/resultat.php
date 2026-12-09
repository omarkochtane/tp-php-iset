<?php

$nom = isset($_GET['nom']) ? $_GET['nom'] : '';
$prenom = isset($_GET['prenom']) ? $_GET['prenom'] : '';
$age = isset($_GET['age']) ? $_GET['age'] : '';


if (empty($nom) || empty($prenom) || empty($age)) {
    echo "romplissage obligatoire";
} 

elseif (!preg_match("/^[a-zA-Z ]*$/", $nom) || !preg_match("/^[a-zA-Z ]*$/", $prenom)) {
    echo "Erreur nom ou prenom";
}

elseif (!is_numeric($age)) {
    echo "Erreur age";
} 
else {
    
    echo "tout valide";
    
}
?>