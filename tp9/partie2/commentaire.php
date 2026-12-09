<?php
session_start();

// 1. Verif session
if(!isset($_SESSION['nom'])){
    header("Location: login.php");
    exit();
}


if(isset($_COOKIE['a_commente'])){
    echo "<h2>Vous avez déjà publié un commentaire</h2>";
    echo "Contenu : " . htmlspecialchars($_COOKIE['contenu_commentaire']) . "<br>";
    echo "<a href='affichage.php'>Voir page affichage</a>";
    exit();
}

// 3. Traitement mta3 l-formulaire
if(isset($_POST['com'])){
    $com_text = $_POST['com'];
    
    
    setcookie("a_commente", "oui", time() + 1200);
    setcookie("contenu_commentaire", $com_text, time() + 1200);
    
    header("Location: affichage.php");
    exit();
}
?>

<h2>Bienvenue <?php echo htmlspecialchars($_SESSION['nom']); ?></h2>
<form method="POST">
    <label>Votre commentaire :</label><br>
    <textarea name="com" required></textarea><br>
    <button type="submit">Publier</button>
</form>