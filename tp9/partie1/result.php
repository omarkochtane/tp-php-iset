<?php
session_start();

if(!isset($_SESSION['nom'])){
    header("Location: login.php");
    exit();
}

echo "<h2>Résultat</h2>";
echo "Nom: " . htmlspecialchars($_SESSION['nom']) . "<br>";


$user_vote_cookie = "choix_vote_" . $_SESSION['nom'];

if(isset($_COOKIE[$user_vote_cookie])){
    echo "Votre vote personnel: " . htmlspecialchars($_COOKIE[$user_vote_cookie]);
} else {
    echo "Enti mazelt ma votit-ch!";
}
?>

<br><br>
<a href="vote.php">Retour</a> | <a href="logout.php">Deconnexion</a>