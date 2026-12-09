<?php

namespace App\entite;


class Administrator extends Utilisateur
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