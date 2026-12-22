<?php
require __DIR__ . '/../functions/auth.php';
requireLogin();
?>
<!DOCTYPE html>
<html lang="fr">
<head><meta charset="UTF-8"><title>Accueil</title></head>
<body>
    <p>Bonjour <?= htmlspecialchars($_SESSION['librarian_name']) ?></p>
    <a href="/logout.php">Se déconnecter</a>
</body>
</html>