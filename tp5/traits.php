<?php

    $nom = $_POST['nom'];
    $mp = $_POST['mp'];

    
    if ($nom === "" || $mp === "") {
        echo " M3abi el champs lkol ";
    }
  
    elseif ($nom !== "admin") {
        echo " Utilisateur inconnu.";
    }
   
    elseif (!preg_match('/^[a-zA-Z0-9_-]{4,10}$/', $mp)) {
        echo " Mot de passe lazem ykoun bin 4 w 10 caractères (lettres, chiffres, - ou _).";
    }
 
   echo("kol chey s7i7");

?>