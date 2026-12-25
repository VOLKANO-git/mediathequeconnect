<?php
require __DIR__ . '/../config/database.php';
require __DIR__ . '/../functions/auth.php';
require __DIR__ . '/../functions/pret.php';

requireLogin();

$loans = [];
$error = '';

try {
    $pdo = getConnection();

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $id = filter_var($_POST['pret_id'] ?? '', FILTER_VALIDATE_INT);
        if ($id !== false && returnLoan($pdo, $id) === 1) {
            setFlash('Retour enregistré.');
        } else {
            setFlash('Ce prêt est introuvable ou déjà rendu.');
        }
        header('Location: /prets.php');
        exit;
    }

    $loans = getCurrentLoans($pdo);
} catch (PDOException $e) {
    error_log($e->getMessage());
    $error = 'Une erreur est survenue. Veuillez réessayer plus tard.';
}

$pageTitle = 'Prêts en cours';
require __DIR__ . '/../includes/header.php';
?>
<h1>Prêts en cours</h1>

<?php if ($flash = getFlash()): ?>
<p class="success"><?= h($flash) ?></p>
<?php endif; ?>

<p><a class="btn" href="/pret_ajouter.php">+ Nouveau prêt</a></p>

<?php if ($error !== ''): ?>
<p class="error"><?= h($error) ?></p>
<?php elseif (count($loans) === 0): ?>
<p>Aucun prêt en cours.</p>
<?php else: ?>
<table>
    <tr>
        <th>Adhérent</th>
        <th>Ouvrage</th>
        <th>Sortie</th>
        <th>Retour prévu</th>
        <th>Action</th>
    </tr>
    <?php foreach ($loans as $loan): ?>
    <tr>
        <td><?= h($loan['nom'] . ' ' . $loan['prenom']) ?></td>
        <td><?= h($loan['titre']) ?></td>
        <td><?= h($loan['date_sortie']) ?></td>
        <td>
            <?= h($loan['date_retour_prevue']) ?>
            <?php if ($loan['en_retard']): ?><strong style="color:#b3261e"> (en retard)</strong><?php endif; ?>
        </td>
        <td>
            <form method="post">
                <input type="hidden" name="pret_id" value="<?= (int) $loan['id'] ?>">
                <button type="submit">Marquer le retour</button>
            </form>
        </td>
    </tr>
    <?php endforeach; ?>
</table>
<?php endif; ?>

<?php require __DIR__ . '/../includes/footer.php'; ?>