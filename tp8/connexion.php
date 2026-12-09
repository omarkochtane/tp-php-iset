<?php
// connexion.php
$host = '127.0.0.1';
$db   = 'AMDB';
$user = 'root';
$pass = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("fema mochkla fel connexion: " . $e->getMessage());
}
?>