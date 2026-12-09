<?php
session_start();

if(!isset($_SESSION['nom'])){
    header("Location: login.php");
    exit();
}

echo "<h2>Page Affichage</h2>";
echo "Utilisateur : " . htmlspecialchars($_SESSION['nom']) . "<br>";

if(isset($_COOKIE['contenu_commentaire'])){
    echo "Commentaire : " . htmlspecialchars($_COOKIE['contenu_commentaire']);
} else {
    echo "Pas de commentaire trouvé.";
}
?>

<br><br>
<a href="logout.php">Deconnexion</a> | 
<a href="supprimer_com.php">Supprimer commentaire</a>