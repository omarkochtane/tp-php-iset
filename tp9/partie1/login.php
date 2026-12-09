<?php
session_start();

if(isset($_POST['nom'])){
    $_SESSION['nom'] = $_POST['nom'];
    header("Location: vote.php");
    exit();
}
?>

<h2>Login</h2>
<form method="POST">
    <input type="text" name="nom" placeholder="Entrer votre nom" required>
    <button type="submit">Entrer</button>
</form>