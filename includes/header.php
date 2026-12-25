<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($pageTitle ?? 'MédiathèqueConnect') ?></title>
    <link rel="stylesheet" href="/css/style.css">
</head>

<body>
    <nav>
        <a href="/index.php">Accueil</a> |
        <a href="/catalogue.php">Catalogue</a> |
        <a href="/ouvrage_ajouter.php">Ajouter un ouvrage</a> |
        <a href="/prets.php">Prêts</a> |
        <?= htmlspecialchars($_SESSION['librarian_name'] ?? '') ?> |
        <a href="/logout.php">Se déconnecter</a>
    </nav>
    <main>