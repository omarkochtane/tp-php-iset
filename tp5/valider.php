<?php
if (isset($_POST['valider'])) {
    
    $cin = $_POST['cin'];
    $nom  = $_POST['nom'];
    $prenom = $_POST['prenom'];
    $cp = $_POST['cp'];

   
    if ($cin == "" || $nom == "" || $prenom == "" || $cp == "") {
        die("CIN, le nom, le prénom et le code postal sont des champs obligatoires ");
    }

    if (!is_numeric($cin) || strlen($cin) != 8) {
        die("el CIN lazem fih 8 arkam bdhabt.");
    }

    
    if (!ctype_alpha($nom)) {
        die("el Nom lazem fih ken hrouf");
    }

    
    if (!ctype_alpha($prenom)) {
        die("el Prénom lazem fih ken hrouf");
    }

    
    if (!is_numeric($cp) || strlen($cp) != 4) {
        die("el code postal lazem fih 4 arkam.");
    }

    
    echo "kol chey s7i7  $prenom $nom";
   }
?>