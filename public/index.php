<?php
require __DIR__ . '/../config/database.php';

try {
    $pdo = getConnection();
    $statement = $pdo->prepare('SELECT COUNT(*) FROM ouvrage');
    $statement->execute();
    echo "Connexion OK : " . $statement->fetchColumn() . " ouvrages";
} catch (PDOException $e) {
    error_log($e->getMessage()); // detail for you, in the logs
    echo "Une erreur est survenue. Veuillez réessayer plus tard.";
}