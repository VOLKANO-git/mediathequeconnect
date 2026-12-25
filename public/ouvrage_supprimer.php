<?php
require __DIR__ . '/../config/database.php';
require __DIR__ . '/../functions/auth.php';
require __DIR__ . '/../functions/ouvrage.php';

requireLogin();

$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);
if ($id === false) {
    setFlash('Ouvrage introuvable.');
    header('Location: /catalogue.php');
    exit;
}

$book = null;
$loans = 0;
$error = '';

try {
    $pdo = getConnection();
    $book = getBook($pdo, $id);
    if (!$book) {
        setFlash('Ouvrage introuvable.');
        header('Location: /catalogue.php');
        exit;
    }

    $loans = countBookLoans($pdo, $id);

    if ($_SERVER['REQUEST_METHOD'] === 'POST' && $loans === 0) {
        deleteBook($pdo, $id);
        setFlash('Ouvrage supprimé.');
        header('Location: /catalogue.php');
        exit;
    }
} catch (PDOException $e) {
    error_log($e->getMessage());
    $error = 'Une erreur est survenue. Veuillez réessayer plus tard.';
}

$pageTitle = 'Supprimer un ouvrage';
require __DIR__ . '/../includes/header.php';
?>
<h1>Supprimer un ouvrage</h1>

<?php if ($error !== ''): ?>
<p style="color:red"><?= h($error) ?></p>
<?php elseif ($loans > 0): ?>
<p style="color:red">
    « <?= h($book['titre']) ?> » ne peut pas être supprimé : il a <?= $loans ?> prêt(s) enregistré(s).
    L'historique des prêts est conservé.
</p>
<?php else: ?>
<p>Voulez-vous vraiment supprimer « <?= h($book['titre']) ?> » ?</p>
<form method="post">
    <button type="submit">Oui, supprimer</button>
</form>
<?php endif; ?>

<p><a href="/catalogue.php">Retour au catalogue</a></p>

<?php require __DIR__ . '/../includes/footer.php'; ?>