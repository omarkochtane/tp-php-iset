<?php
require_once 'connection.php';

try {
    // 1. Création de la table TabFilm (Nom de table corrigé : tabannee)
    $sql1 = "CREATE TABLE IF NOT EXISTS TabFilm (
        idFilm BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        titre VARCHAR(40) NOT NULL,
        idAnnee BIGINT UNSIGNED,
        FOREIGN KEY (idAnnee) REFERENCES tabannee(idAnnee) 
    )";
    $pdo->exec($sql1);
    echo "Table TabFilm créée avec succès.<br>";

    // 2. Création de la table Tab_Film_Genre
    $sql2 = "CREATE TABLE IF NOT EXISTS Tab_Film_Genre (
        cleFG BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        idFilm BIGINT UNSIGNED,
        idGenre INT,
        FOREIGN KEY (idFilm) REFERENCES TabFilm(idFilm),
        FOREIGN KEY (idGenre) REFERENCES tabgenre(idGenre)
    )";
    $pdo->exec($sql2);
    echo "Table Tab_Film_Genre créée avec succès.<br>";

} catch (PDOException $e) {
    die("Erreur de création : " . $e->getMessage());
}
?>