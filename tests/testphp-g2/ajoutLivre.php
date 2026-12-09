<?php
require_once 'connection.php';
if ($_SERVER['REQUEST_METHOD']==='POST') {
    $titre=$_POST['titre'];
    $auteur=$_POST['auteur'];
    $annee=$_POST['annee'];

    try {
        $stmt=$pdo->prepare("INSERT INTO livre (titre, auteur, annee) VALUES (:titre,:auteur,:annee)");
        $stmt->bindParam(':titre',$titre);
        $stmt->bindParam(':auteur',$auteur);
        $stmt->bindParam(':annee',$annee);
        $stmt->execute();
        echo"livre ajoute";
    } catch(PDOException $e) {
        echo"erreur d ajout du livre".$e->getMessage();
    }}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title></title>
</head><body>

    <form method="POST" action="">      
        <label for="titre">titre</label>
        <input type="text" id="titre" name="titre" required><br><br>

        <label for="auteur">auteur</label>
        <input type="text" id="auteur" name="auteur" required><br><br>

        <label for="annee">annee</label>
        <input type="number" id="annee" name="annee" required><br><br>

        <input type="submit" value="ajouter">
    </form>
</body></html>  