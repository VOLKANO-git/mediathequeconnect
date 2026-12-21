<?php
session_start();

function requireLogin(): void
{
    if (!isset($_SESSION['librarian_id'])) {
        header('Location: /login.php');
        exit;
    }
}