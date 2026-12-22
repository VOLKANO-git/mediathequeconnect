<?php
require __DIR__ . '/../functions/auth.php';
requireLogin();

$pageTitle = 'Accueil';
require __DIR__ . '/../includes/header.php';
?>
<h1>Bonjour <?= htmlspecialchars($_SESSION['librarian_name']) ?></h1>
<p><a href="/catalogue.php">Consulter le catalogue</a></p>
<?php require __DIR__ . '/../includes/footer.php'; ?>