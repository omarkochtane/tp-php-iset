<?php

function calculerSomme($a, $b)
{
    return $a + $b;
}

function calculerProduit($prix, $quantite)
{
    return $prix * $quantite;
}

function afficherFacture($total)
{
    echo "Le montant a payer est : " . $total;
}

$prix = 15;
$quantite = 4;

$total = calculerProduit($prix, $quantite);

echo "Le prix total est : " . $total . "<br>";

afficherFacture($total);

?>