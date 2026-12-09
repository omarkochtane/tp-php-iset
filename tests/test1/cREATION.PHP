<?php
include 'connexion.php';
try {
    // 1. Table TabFilm
    // Rod belik: anneeSortie lezemha t-pointi 3la Primary Key mte3 tabannee (idAnnee)
    // wala tzid UNIQUE 3la column 'annee' f-table tabannee.
    $sql1 = "CREATE TABLE TabFilm (
        id_film SERIAL PRIMARY KEY,
        titre VARCHAR(40) NOT NULL,
        anneeSortie BIGINT UNSIGNED NOT NULL, -- BIGINT UNSIGNED bech t-pointi 3la idAnnee
        FOREIGN KEY (anneeSortie) REFERENCES tabannee(idAnnee)
    )";
    $conn->exec($sql1);
    echo "Table TabFilm created successfully<br>";

    // 2. Table Tab_Film_Genre
    $sql2 = "CREATE TABLE Tab_Film_Genre (
        cleFG SERIAL PRIMARY KEY,
        film BIGINT UNSIGNED NOT NULL, -- Yelzem BIGINT UNSIGNED kima id_film
        genre INT(11) NOT NULL,        -- Yelzem INT(11) kima idGenre
        FOREIGN KEY (film) REFERENCES TabFilm(id_film),
        FOREIGN KEY (genre) REFERENCES tabgenre(idGenre)
    )";
    $conn->exec($sql2);
    echo "Table Tab_Film_Genre created successfully<br>";

} catch(PDOException $e) {
    echo "Error creating table: " . $e->getMessage();
}
$conn = null;
?>