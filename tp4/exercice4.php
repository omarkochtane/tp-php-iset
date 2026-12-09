<?php

function sommeTotale()
{
    $arguments = func_get_args();
    $nb = func_num_args();

    $somme = 0;

    for ($i = 0; $i < $nb; $i++) {
        $somme = $somme + $arguments[$i];
    }

    echo "La somme des nombres est : " . $somme . "<br>";
    echo "Nombre d'arguments : " . $nb;
}

sommeTotale(5,10,15,20);

?>
