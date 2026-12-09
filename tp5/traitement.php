<?php


    
    
    $nom = $_POST['nom'];
    $mp = $_POST['mp'];

    echo "<h2>resultat</h2>";

    
    if (empty($nom) || empty($mp)) {
        echo " remplissage obligatoire";
    } 
    
  
    elseif (!ctype_alpha($nom)) {
        echo "le nom lettre seulement";
    } 
    
   
    else {
        if ($nom == "admin" && $mp == "phpmyadmin") {
            echo "od5ol kol chey s7i7";
        } else {
            echo "lesem wela l mot de passe ghalet";
        }
    }

    
   

?>