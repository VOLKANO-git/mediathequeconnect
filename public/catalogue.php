<?php
require __DIR__ . '/../config/database.php';
require __DIR__ . '/../functions/auth.php';
require __DIR__ . '/../functions/ouvrage.php';

requireLogin();

$search = isset($_GET['q']) && is_string($_GET['q']) ? trim($_GET['q']) : '';
$search = mb_substr($search, 0, 100);

$books = [];
$error = '';

try {
    $books = searchBooks(getConnection(), $search);
} catch (PDOException $e) {
    error_log($e->getMessage());
    $error = 'Une erreur est survenue. Veuillez réessayer plus tard.';
}

$pageTitle = 'Catalogue';
require __DIR__ . '/../includes/header.php';
?>
<h1>Catalogue</h1>

<form method="get">
    <input type="text" name="q" value="<?= htmlspecialchars($search) ?>" placeholder="Titre ou auteur">
    <button type="submit">Rechercher</button>
</form>

<?php if ($error !== ''): ?>
<p><?= htmlspecialchars($error) ?></p>
<?php elseif (count($books) === 0): ?>
<p>Aucun ouvrage ne correspond à votre recherche.</p>
<?php else: ?>
<table>
    <tr>
        <th>Titre</th>
        <th>Auteur</th>
        <th>ISBN</th>
        <th>Année</th>
        <th>Exemplaires</th>
        <th>Actions</th>
    </tr>
    <?php foreach ($books as $book): ?>
    <tr>
        <td><?= htmlspecialchars($book['titre']) ?></td>
        <td><?= htmlspecialchars($book['auteur']) ?></td>
        <td><?= htmlspecialchars($book['isbn']) ?></td>
        <td><?= htmlspecialchars((string) $book['annee_publication']) ?></td>
        <td><?= htmlspecialchars((string) $book['nb_exemplaires']) ?></td>
        <td>
            <a href="/ouvrage_modifier.php?id=<?= (int) $book['id'] ?>">Modifier</a> |
            <a href="/ouvrage_supprimer.php?id=<?= (int) $book['id'] ?>">Supprimer</a>
        </td>
    </tr>
    <?php endforeach; ?>
</table>
<?php endif; ?>

<?php require __DIR__ . '/../includes/footer.php'; ?>