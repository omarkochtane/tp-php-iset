<?php

function messageBienvenue()
{
    echo "Bienvenue sur le site de gestion des etudiants <br>";
}

function saluerEtudiant($nom)
{
    echo "Bonjour " . $nom . ", nous vous souhaitons une bonne journee.";
}

messageBienvenue();

saluerEtudiant("Omar");

?>