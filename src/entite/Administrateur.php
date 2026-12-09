<?php

namespace App\entite;


class Administrateur extends Utilisateur
{
    public function getRole (): string
    {
        return "admin";
    }

    public function peutGererUtilisateur (): bool
    {
        return true ;
    }
}
?>