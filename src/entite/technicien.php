<?php

class Technicien extends Utilisateur
{
    private string $specialite ;

    public function __construct (
        string $id ,
        string $nom ,
        string $prenom ,
        string $email ,
        string $specialite
    ) {
        parent :: __construct (
        $id ,
        $nom ,
        $prenom ,
        $email
        );

        $this -> specialite = $specialite ;
    }

    public function getRole(): string
    {
        return "technicien";
    }
    
    public function getSpecialite (): string
    {
        return $this -> specialite ;
    }



}
?>