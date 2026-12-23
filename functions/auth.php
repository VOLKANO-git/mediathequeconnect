<?php
session_start();

function requireLogin(): void
{
    if (!isset($_SESSION['librarian_id'])) {
        header('Location: /login.php');
        exit;
    }
}
function h(?string $text): string
{
    return htmlspecialchars((string) $text);
}

function setFlash(string $message): void
{
    $_SESSION['flash'] = $message;
}

function getFlash(): string
{
    $message = $_SESSION['flash'] ?? '';
    unset($_SESSION['flash']);
    return is_string($message) ? $message : '';
}