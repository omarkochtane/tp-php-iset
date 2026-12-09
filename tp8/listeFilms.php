<?php
require_once 'connexion.php';

$queryAnnee = $pdo->query("SELECT * FROM tabannee");
$annees = $queryAnnee->fetchAll(PDO::FETCH_ASSOC);

$films = [];

if (isset($_POST['idA'])) {
    $idAnneeChoisie = $_POST['idA'];
    

    $stmt = $pdo->prepare("SELECT * FROM tabfilm WHERE anneeSortie = ?");
    $stmt->execute([$idAnneeChoisie]);
    $films = $stmt->fetchAll(PDO::FETCH_ASSOC);
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Affichage des Films</title>
</head>
<body>
    <h2>Recherche de films par année</h2>
    
    <form method="POST" action="">
        <label>Choisir une année :</label>
        <select name="idA">
            <?php foreach ($annees as $a): ?>
                <option value="<?= $a['idAnnee'] ?>"> <?= $a['annee'] ?> </option>
            <?php endforeach; ?>
        </select>
        <input type="submit" value="Afficher">
    </form>

    <hr>

    <?php if (isset($_POST['idA'])): ?>
        <h3>Résultats :</h3>
        <?php if ($films): ?>
            <table border="1">
                <tr>
                    <th>ID Film</th>
                    <th>Titre</th>
                </tr>
                <?php foreach ($films as $f): ?>
                    <tr>
                        <td><?= $f['idFilm'] ?></td>
                        <td><?= $f['titre'] ?></td>
                    </tr>
                <?php endforeach; ?>
            </table>
        <?php else: ?>
            <p>Mafama 7atta film fi hal 3am hedha.</p>
        <?php endif; ?>
    <?php endif; ?>

</body>
</html>