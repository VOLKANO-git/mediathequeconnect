<?php?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($pageTitle ?? 'MédiathèqueConnect') ?></title>
</head>
<body>
<nav>
    <a href="/index.php">Accueil</a> |
    <a href="/catalogue.php">Catalogue</a> |
    <?= htmlspecialchars($_SESSION['librarian_name'] ?? '') ?> |
    <a href="/logout.php">Se déconnecter</a>
</nav>
<main>