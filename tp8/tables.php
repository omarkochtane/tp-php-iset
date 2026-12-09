<?php
require_once 'connexion.php';

try {
    
    $sql1 = "CREATE TABLE  TabFilm (
        idFilm SERIAL PRIMARY KEY,
        titre VARCHAR(40),
        anneeSortie BIGINT UNSIGNED,
        FOREIGN KEY (anneeSortie) REFERENCES TabAnnee(idAnnee)
    )";
    $pdo->exec($sql1);

    $sql2 = "CREATE TABLE  Tab_Film_Genre (
        cleFG SERIAL PRIMARY KEY,
        film BIGINT UNSIGNED,
        genre INT,
        FOREIGN KEY (film) REFERENCES TabFilm(idFilm),
        FOREIGN KEY (genre) REFERENCES TabGenre(idGenre)
    )";
    $pdo->exec($sql2);

    echo "tsan3ou mriglin";
} catch (PDOException $e) {
    echo "erreur:" . $e->getMessage();
}
?>