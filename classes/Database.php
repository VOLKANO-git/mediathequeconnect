<?php
declare(strict_types=1);

class Database
{
    private ?PDO $pdo = null;

    public function __construct(
        private string $dsn,
        private string $user,
        private string $password
    ) {}

    public function getConnexion(): PDO
    {
        if ($this->pdo === null) {
            $this->pdo = new PDO($this->dsn, $this->user, $this->password, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            ]);
        }
        return $this->pdo;
    }
}