<?php
session_start();

if(isset($_POST['nom'])){
    $_SESSION['nom'] = $_POST['nom'];
    header("Location: commentaire.php");
    exit();
}
?>

<h2>Connexion</h2>
<form method="POST">
    <input type="text" name="nom" placeholder="Saisir votre nom" required>
    <button type="submit">Accéder</button>
</form>