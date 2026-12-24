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

$errors = [];
$categories = [];
$old = [];

try {
    $pdo = getConnection();
    $book = getBook($pdo, $id);
    if (!$book) {
        setFlash('Ouvrage introuvable.');
        header('Location: /catalogue.php');
        exit;
    }

    $categories = getAllCategories($pdo);
    $old = $book;   

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $old = $_POST;
        [$errors, $clean] = validateBookInput($_POST, array_map('intval', array_column($categories, 'id')));

        if (count($errors) === 0) {
            $pdo->beginTransaction();
            updateBook($pdo, $id, $clean);
            replaceBookCategories($pdo, $id, $clean['categories']);
            $pdo->commit();

            setFlash('Ouvrage modifié avec succès.');
            header('Location: /catalogue.php');
            exit;
        }
    }
} catch (PDOException $e) {
    if (isset($pdo) && $pdo->inTransaction()) {
        $pdo->rollBack();
    }
    if (($e->errorInfo[1] ?? 0) === 1062) {
        $errors[] = 'Cet ISBN existe déjà dans le catalogue.';
    } else {
        error_log($e->getMessage());
        $errors[] = 'Une erreur est survenue. Veuillez réessayer plus tard.';
    }
}

$pageTitle = 'Modifier un ouvrage';
require __DIR__ . '/../includes/header.php';
?>
<h1>Modifier un ouvrage</h1>

<?php foreach ($errors as $error): ?>
<p style="color:red"><?= h($error) ?></p>
<?php endforeach; ?>

<?php $submitLabel = 'Enregistrer'; require __DIR__ . '/../includes/ouvrage_form.php'; ?>

<p><a href="/catalogue.php">Annuler</a></p>

<?php require __DIR__ . '/../includes/footer.php'; ?>