<?php
function searchBooks(PDO $pdo, string $search = ''): array
{
    $statement = $pdo->prepare(
        'SELECT id, titre, auteur, isbn, annee_publication, nb_exemplaires
         FROM ouvrage
         WHERE titre LIKE :titre OR auteur LIKE :auteur
         ORDER BY titre'
    );
    $like = '%' . $search . '%';
    $statement->execute(['titre' => $like, 'auteur' => $like]);
    return $statement->fetchAll();
}