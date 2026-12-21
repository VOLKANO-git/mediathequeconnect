<?php
function findLibrarianByEmail(PDO $pdo, string $email): array|false
{
    $statement = $pdo->prepare('SELECT * FROM bibliothecaire WHERE email = :email');
    $statement->execute(['email' => $email]);
    return $statement->fetch();
}