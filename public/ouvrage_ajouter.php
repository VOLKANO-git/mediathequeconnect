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


$pageTitle = 'Ajouter un ouvrage';
require __DIR__ . '/../includes/header.php';
?>
<h1>Ajouter un ouvrage</h1>

<?php foreach ($errors as $error): ?>
<p style="color:red"><?= h($error) ?></p>
<?php endforeach; ?>

<?php $submitLabel = 'Ajouter'; require __DIR__ . '/../includes/ouvrage_form.php'; ?>
<?php require __DIR__ . '/../includes/footer.php'; ?>