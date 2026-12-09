<!DOCTYPE html>
<html>
<head>
    <title>Poste - Calcul d'expédition</title>
</head>
<body>
    <h2>Formulaire d'expédition</h2>
    <form method="POST">
        Nom: <input type="text" name="nom" required><br>
        Adresse: <input type="text" name="adr" required><br>
        Ville: <input type="text" name="ville" required><br>
        Code Postal: <input type="number" name="cp" required><br>
        Recommandé: <input type="checkbox" name="rec"><br>
        
        <hr>
        Type: 
        <select name="type">
            <option value="lettre">Lettre</option>
            <option value="colis">Colis</option>
        </select><br>
        
        Accusé (pour Lettre): <input type="checkbox" name="accuse"><br>
        Poids (pour Colis): <input type="number" step="0.1" name="poids"><br>
        
        <input type="submit" value="Calculer le prix">
    </form>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        require_once 'Lettre.class.php';
        require_once 'Colis.class.php';

        $rec = isset($_POST['rec']) ? true : false;
        
        if ($_POST['type'] == "lettre") {
            $acc = isset($_POST['accuse']) ? true : false;
            $obj = new Lettre($_POST['nom'], $_POST['adr'], $_POST['ville'], $_POST['cp'], $rec, $acc);
        } else {
            $poids = $_POST['poids'] ?? 0;
            $obj = new Colis($_POST['nom'], $_POST['adr'], $_POST['ville'], $_POST['cp'], $rec, $poids);
        }

        echo "<h3>Le prix d'expédition est: " . $obj->prix() . " DT</h3>";
    }
    ?>
</body>
</html>