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
function getAllCategories(PDO $pdo): array
{
    $statement = $pdo->prepare('SELECT id, libelle FROM categorie ORDER BY libelle');
    $statement->execute();
    return $statement->fetchAll();
}

function validateBookInput(array $in, array $validIds): array
{
    $text = fn(string $key): string => is_string($in[$key] ?? null) ? trim($in[$key]) : '';
    $errors = [];

    $titre = $text('titre');
    $auteur = $text('auteur');
    $isbn = $text('isbn');
    if ($titre === '' || mb_strlen($titre) > 255) {
        $errors[] = 'Le titre est obligatoire (255 caractères maximum).';
    }
    if ($auteur === '' || mb_strlen($auteur) > 150) {
        $errors[] = "L'auteur est obligatoire (150 caractères maximum).";
    }
    if ($isbn === '' || mb_strlen($isbn) > 20) {
        $errors[] = "L'ISBN est obligatoire (20 caractères maximum).";
    }

    $annee = $text('annee_publication') === '' ? null : filter_var(
        $text('annee_publication'),
        FILTER_VALIDATE_INT,
        ['options' => ['min_range' => 1000, 'max_range' => (int) date('Y')]]
    );
    if ($annee === false) {
        $errors[] = "L'année doit être un nombre entre 1000 et " . date('Y') . '.';
    }

    $copies = filter_var($text('nb_exemplaires'), FILTER_VALIDATE_INT, ['options' => ['min_range' => 0, 'max_range' => 1000]]);
    if ($copies === false) {
        $errors[] = "Le nombre d'exemplaires doit être un entier entre 0 et 1000.";
    }

    $categories = is_array($in['categories'] ?? null)
        ? array_values(array_unique(array_map('intval', array_filter($in['categories'], 'is_string'))))
        : [];
    if (count($categories) === 0) {
        $errors[] = 'Choisissez au moins une catégorie.';
    } elseif (count(array_diff($categories, $validIds)) > 0) {
        $errors[] = 'Une catégorie sélectionnée est invalide.';
    }

    return [$errors, [
        'titre' => $titre,
        'auteur' => $auteur,
        'isbn' => $isbn,
        'annee_publication' => $annee,
        'nb_exemplaires' => $copies,
        'categories' => $categories,
    ]];
}

function createBook(PDO $pdo, array $data): void
{
    $pdo->beginTransaction();
    try {
        $pdo->prepare(
            'INSERT INTO ouvrage (titre, auteur, isbn, annee_publication, nb_exemplaires)
             VALUES (:titre, :auteur, :isbn, :annee, :copies)'
        )->execute([
            'titre' => $data['titre'],
            'auteur' => $data['auteur'],
            'isbn' => $data['isbn'],
            'annee' => $data['annee_publication'],
            'copies' => $data['nb_exemplaires'],
        ]);
        $bookId = (int) $pdo->lastInsertId();

        $link = $pdo->prepare('INSERT INTO ouvrage_categorie (ouvrage_id, categorie_id) VALUES (:book, :category)');
        foreach ($data['categories'] as $categoryId) {
            $link->execute(['book' => $bookId, 'category' => $categoryId]);
        }
        $pdo->commit();
    } catch (PDOException $e) {
        $pdo->rollBack();
        throw $e;
    }
}