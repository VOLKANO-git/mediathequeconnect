<?php
require __DIR__ . '/../config/database.php';
require __DIR__ . '/../functions/auth.php';
require __DIR__ . '/../functions/pret.php';

requireLogin();

$errors = [];
$members = [];
$books = [];

try {
    $pdo = getConnection();
    $members = getActiveMembers($pdo);
    $books = getAvailableBooks($pdo);

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $memberId = filter_var($_POST['adherent_id'] ?? '', FILTER_VALIDATE_INT);
        $bookId = filter_var($_POST['ouvrage_id'] ?? '', FILTER_VALIDATE_INT);

        if ($memberId === false || $bookId === false) {
            $errors[] = 'Choisissez un adhérent et un ouvrage.';
        } else {
            $error = createLoan($pdo, $memberId, $bookId);
            if ($error === '') {
                setFlash('Prêt enregistré. Retour prévu dans 21 jours.');
                header('Location: /prets.php');
                exit;
            }
            $errors[] = $error;
        }
    }
} catch (PDOException $e) {
    if (isset($pdo) && $pdo->inTransaction()) {
        $pdo->rollBack();
    }
    error_log($e->getMessage());
    $errors[] = 'Une erreur est survenue. Veuillez réessayer plus tard.';
}

$pageTitle = 'Nouveau prêt';
require __DIR__ . '/../includes/header.php';
?>
<h1>Nouveau prêt</h1>

<?php foreach ($errors as $error): ?>
<p class="error"><?= h($error) ?></p>
<?php endforeach; ?>

<form method="post">
    <p><label>Adhérent
            <select name="adherent_id" required>
                <option value="">-- Choisir --</option>
                <?php foreach ($members as $m): ?>
                <option value="<?= (int) $m['id'] ?>"><?= h($m['nom'] . ' ' . $m['prenom']) ?></option>
                <?php endforeach; ?>
            </select></label></p>
    <p><label>Ouvrage
            <select name="ouvrage_id" required>
                <option value="">-- Choisir --</option>
                <?php foreach ($books as $b): ?>
                <option value="<?= (int) $b['id'] ?>"><?= h($b['titre'] . ' (' . $b['auteur'] . ')') ?></option>
                <?php endforeach; ?>
            </select></label></p>
    <button type="submit">Enregistrer le prêt</button>
</form>

<?php require __DIR__ . '/../includes/footer.php'; ?>