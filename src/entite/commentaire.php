<?php 

namespace App\entite;

use App\contrat\interfaceNotifiable;

class Commentaire implements interfaceNotifiable

{
    protected int $id;
    protected string $titre;
    protected string $description;
    protected string $datecreation;
    private Ticket $ticket;
    //protected Utilisateur $createur ;

    public function __construct(
        int $id,
        string $titre,
        string $description,
        string $datecreation,
        Ticket $ticket
        //Utilisateur $createur

    ) {
        $this->id = $id;
        $this->titre = $titre;
        $this->description = $description;
        $this->datecreation = $datecreation;
        $this->ticket = $ticket;
        //$this->createur = $createur;
    }

    // Getteurs

    public function getId(): int
    {
        return $this->id;

    }
    public function getTitre()
    {
        return $this->titre;

    }
    public function getDescription()
    {
        return $this->description;

    }
    public function getdateCreation()
    {
        return $this->datecreation;

    }
    public function getTicket(): Ticket
    {
        return $this->ticket;

    }
    public function getNotificationMessage (): string
    {
        return "Un nouveau commentaire \"" . $this->getTitre() . "\" a été ajouté au ticket #" . $this->getTicket()->getId() . ".";
    }
    /* public function getcreateur(): Utilisateur
    {
        return $this->createur;

    } */

    // Setteurs


    public function afficheCommentaire(): void
    {
        /* echo $this->id . "<br>";
        echo $this->titre . "<br>";
        echo $this->description . "<br>";
        echo $this->priorite . "<br>";
        echo $this->statut . "<br>";
        echo $this->datecreation . "<br>";
        echo "----------------------------- <br>"; */
        echo "<table class='table-tickets'>";

        echo "<tr>";
        echo "<td>" . htmlspecialchars($this->id) . "</td>";
        echo "<td>" . htmlspecialchars($this->titre) . "</td>";
        echo "<td>" . htmlspecialchars($this->description) . "</td>";
        echo "<td>" . htmlspecialchars($this->datecreation) . "</td>";
        //echo "<td>" . $this->getcreateur() . "</td>";
        echo "</tr>";

        echo "</table>";
    }


    
}

?>