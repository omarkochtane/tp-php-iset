<?php

$site = "MonSiteWeb";

function compteurVisite()
{
    static $compteur = 0;
    global $site;

    $compteur++;

    echo "Site : " . $site . "<br>";
    echo "Visite numero : " . $compteur . "<br><br>";
}

compteurVisite();
compteurVisite();
compteurVisite();

?>