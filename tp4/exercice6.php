<?php

function afficherBienvenue()
{
    echo "Bienvenue dans le systeme d'inscription a la formation PHP <br><br>";
}

$formation = "Developpement PHP";

function afficherFormation()
{
    global $formation;
    echo "Formation : " . $formation . "<br><br>";
}

function compteurInscription()
{
    static $n = 0;
    $n++;
    echo "Inscription numero : " . $n . "<br>";
}

$prix = 100;

function modifierPrix($prix)
{
    $prix = $prix + 20;
    echo "Prix dans la fonction : " . $prix . "<br>";
}

$nbParticipants = 10;

function ajouterParticipants(&$nbParticipants)
{
    $nbParticipants = $nbParticipants + 5;
}

function listeParticipants()
{
    $n = func_num_args();
    $participants = func_get_args();

    echo "Nombre de participants : " . $n . "<br>";

    for ($i = 0; $i < $n; $i++) {
        echo $participants[$i] . "<br>";
    }
}

afficherBienvenue();

afficherFormation();

compteurInscription();
compteurInscription();
compteurInscription();

echo "<br>";

echo "Prix avant : " . $prix . "<br>";
modifierPrix($prix);
echo "Prix apres : " . $prix . "<br>";

echo "<br>";

echo "Participants avant : " . $nbParticipants . "<br>";
ajouterParticipants($nbParticipants);
echo "Participants apres : " . $nbParticipants . "<br>";

echo "<br>";

listeParticipants("Ali","Omar","Sami","Amine");

?>