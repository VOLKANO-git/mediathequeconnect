<?php
require __DIR__ . '/../classes/Database.php';

$dsn = 'mysql:host=' . getenv('DB_HOST') . ';dbname=' . getenv('DB_NAME') . ';charset=utf8mb4';

$db = new Database($dsn, getenv('DB_USER'), getenv('DB_PASSWORD'));
$db->getConnexion();

echo 'Connexion OK';