<?php

namespace App\depot;

use App\Database\Database;
use PDO;

class DepotUtilisateurMySQL
{
    private PDO $pdo;

    public function __construct()
    {
        $this->pdo = Database::getConnection();
    }

    public function findByEmail(string $email): ?array
    {
        $query = $this->pdo->prepare(
            "SELECT * FROM users WHERE email = :email LIMIT 1"
        );

        $query->execute([
            "email" => $email
        ]);

        $utilisateur = $query->fetch(PDO::FETCH_ASSOC);

        return $utilisateur ?: null;
    }
}


?>