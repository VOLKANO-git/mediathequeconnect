<?php
require __DIR__ . '/../config/database.php';
require __DIR__ . '/../functions/auth.php';
require __DIR__ . '/../functions/bibliothecaire.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = filter_var($_POST['email'] ?? '', FILTER_VALIDATE_EMAIL);
    $password = $_POST['password'] ?? '';

    try {
        $user = $email ? findLibrarianByEmail(getConnection(), $email) : false;

        if ($user && is_string($password) && password_verify($password, $user['mot_de_passe'])) {
            session_regenerate_id(true); // new session id after login
            $_SESSION['librarian_id'] = $user['id'];
            $_SESSION['librarian_name'] = $user['nom'];
            header('Location: /index.php');
            exit;
        }
        $error = 'Identifiants invalides.';
    } catch (PDOException $e) {
        error_log($e->getMessage());
        $error = 'Une erreur est survenue. Veuillez réessayer plus tard.';
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head><meta charset="UTF-8"><title>Connexion</title></head>
<body>
    <h1>Connexion</h1>
    <p><?= htmlspecialchars($error) ?></p>
    <form method="post">
        <label>Email <input type="email" name="email" required></label>
        <label>Mot de passe <input type="password" name="password" required></label>
        <button type="submit">Se connecter</button>
    </form>
</body>
</html>