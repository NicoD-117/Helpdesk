<?php

class Collaborateur extends Utilisateur
{
    public function getRole (): string
    {
        return "troufion";
    }

    public function peutCreerTicket(): bool
    {
        return true ;
    }
}
?>