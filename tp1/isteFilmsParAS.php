<?php
require_once 'connection.php';

try {
    // 1. Récupérer les années (Table tabannee sans le :)
    $anneesStmt = $pdo->query("SELECT idAnnee, annee FROM `tabannee` "); 
    $annees = $anneesStmt->fetchAll(PDO::FETCH_ASSOC);

    echo "<h2>Recherche par année</h2>";
    echo "<form method='POST'>";
    echo "<select name='idAnnee'>";
    foreach ($annees as $annee) {
        echo "<option value='" . $annee['idAnnee'] . "'>" . $annee['annee'] . "</option>";
    }
    echo "</select>";
    echo " <input type='submit' value='Afficher les films'>";
    echo "</form>";

    // 2. Si une année est sélectionnée
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['idAnnee'])) {
        $idAnnee = $_POST['idAnnee'];

        // Tasli7 el SQL: testa3mel g.genre khater g.libelle ma mchetech 3andek
        $sql = "SELECT f.titre, g.genre 
                FROM tabfilm f 
                JOIN Tab_Film_Genre fg ON f.idFilm = fg.idFilm 
                JOIN tabgenre g ON fg.idGenre = g.idGenre 
                WHERE f.idAnnee = :idAnnee";
        
        $filmsStmt = $pdo->prepare($sql);
        $filmsStmt->execute([':idAnnee' => $idAnnee]);
        $films = $filmsStmt->fetchAll(PDO::FETCH_ASSOC);

        if ($films) {
            echo "<h3>Résultats :</h3><ul>";
            foreach ($films as $film) {
                // Hna nesta3mlou ['genre']
                echo "<li><strong>" . htmlspecialchars($film['titre']) . "</strong> - Genre: " . htmlspecialchars($film['genre']) . "</li>";
            }
            echo "</ul>";
        } else {
            echo "<p>Aucun film trouvé pour cette année.</p>";
        }
    }
} catch (PDOException $e) {
    die("Erreur : " . $e->getMessage());
}
?>