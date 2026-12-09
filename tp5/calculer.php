<?php

if (isset($_GET['n1']) && isset($_GET['n2']) && isset($_GET['op'])) {
    
    $n1 = $_GET['n1'];
    $n2 = $_GET['n2'];
    $op = $_GET['op'];
    $erreur = "";
    $resultat = "";
    if (empty($n1) && $n1 !== "0" || empty($n2) && $n2 !== "0"|| empty($op)) {
        $erreur = "3abi les champs el kol bch najmou ne7sbou !";
    }

    elseif (!is_numeric($n1) || !is_numeric($n2)) {
        $erreur = "het numro 1 w numro 2 ykounou des nombres";
    } 
    else {
       
        switch ($op) {
            case "plus":
                $resultat = $n1 + $n2;
                break;
            case "moins":
                $resultat = $n1 - $n2;
                break;
            case "fois":
                $resultat = $n1 * $n2;
                break;
            case "div":
               
                if ($n2 == 0) {
                    $erreur = "mnjmouch na9smou 3le 0";
                } else {
                    $resultat = $n1 / $n2;
                }
                break;
            default:
                $erreur = "operation mhich mwjouda 3andi mte3 clavier proffesionelle";
        }
    }

    
    if ($erreur != "") {
        echo "<h3>$erreur</h3>";
    } else {
        echo "<h3>hai netijetk: $resultat</h3>";
    }

} 


?>