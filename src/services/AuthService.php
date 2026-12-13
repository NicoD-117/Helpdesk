<?php

namespace App\services;

use App\depot\DepotUtilisateurMySQL;

class AuthService
{
    public function __construct(
        private DepotUtilisateurMySQL $repository
    ) {
    }

    public function authentifier(
        string $email,
        string $motDePasse
    ): ?array {

        $utilisateur = $this->repository->findByEmail($email);

        if ($utilisateur === null) {
            return null;
        }

        if (!password_verify($motDePasse, $utilisateur['password'])) {
            return null;
        }

        return $utilisateur;
    }
}

?>