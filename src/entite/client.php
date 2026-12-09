<?php

namespace App\entite;

class Client extends Utilisateur
{
    public function getRole (): string
    {
        return "client";
    }

    public function peutCreerTicket(): bool
    {
        return true ;
    }
}
?>