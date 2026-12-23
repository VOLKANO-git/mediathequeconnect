<?php
require __DIR__ . '/../config/database.php';
require __DIR__ . '/../functions/auth.php';
require __DIR__ . '/../functions/ouvrage.php';

requireLogin();

$isPost = $_SERVER['REQUEST_METHOD'] === 'POST';
$old = $isPost ? $_POST : ['nb_exemplaires' => 1];   
$errors = [];
$categories = [];

try {
    $pdo = getConnection();
    $categories = getAllCategories($pdo);

    if ($isPost) {
        [$errors, $clean] = validateBookInput($_POST, array_map('intval', array_column($categories, 'id')));
        if (count($errors) === 0) {
            createBook($pdo, $clean);
            setFlash('Ouvrage ajouté avec succès.');
            header('Location: /catalogue.php');
            exit;
        }
    }
} catch (PDOException $e) {
    if (($e->errorInfo[1] ?? 0) === 1062) {  
        $errors[] = 'Cet ISBN existe déjà dans le catalogue.';
    } else {
        error_log($e->getMessage());
        $errors[] = 'Une erreur est survenue. Veuillez réessayer plus tard.';
    }
}

$checked = is_array($old['categories'] ?? null) ? array_map('intval', $old['categories']) : [];

$pageTitle = 'Ajouter un ouvrage';
require __DIR__ . '/../includes/header.php';
?>
<h1>Ajouter un ouvrage</h1>

<?php foreach ($errors as $error): ?>
<p style="color:red"><?= h($error) ?></p>
<?php endforeach; ?>

<form method="post">
    <p><label>Titre <input name="titre" value="<?= h($old['titre'] ?? '') ?>" required></label></p>
    <p><label>Auteur <input name="auteur" value="<?= h($old['auteur'] ?? '') ?>" required></label></p>
    <p><label>ISBN <input name="isbn" value="<?= h($old['isbn'] ?? '') ?>" required></label></p>
    <p><label>Année <input type="number" name="annee_publication"
                value="<?= h($old['annee_publication'] ?? '') ?>"></label></p>
    <p><label>Exemplaires <input type="number" name="nb_exemplaires" min="0"
                value="<?= h((string) ($old['nb_exemplaires'] ?? '')) ?>" required></label></p>

    <fieldset>
        <legend>Catégories</legend>
        <?php foreach ($categories as $c): ?>
        <label>
            <input type="checkbox" name="categories[]" value="<?= (int) $c['id'] ?>"
                <?= in_array((int) $c['id'], $checked, true) ? 'checked' : '' ?>>
            <?= h($c['libelle']) ?>
        </label><br>
        <?php endforeach; ?>
    </fieldset>

    <button type="submit">Ajouter</button>
</form>

<?php require __DIR__ . '/../includes/footer.php'; ?>