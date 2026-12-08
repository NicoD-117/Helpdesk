<?php 

class Ticket 
{
    private int $id;
    private string $titre;
    private string $description;
    private string $priorite;
    private string $statut;
    private string $datecreation;

    public function __construct(
        int $id,
        string $titre,
        string $description,
        string $priorite,
        //string $statut,
        string $datecreation

    ) {
        $this->id = $id;
        $this->titre = $titre;
        $this->description = $description;
        $this->priorite = $priorite;
        $this->statut = "Ouvert";
        $this->datecreation = $datecreation;
    }

    // Getteurs

    public function getId()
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
    public function getPriorite()
    {
        return $this->priorite;

    }
    public function getStatut()
    {
        return $this->statut;

    }
    public function getdateCreation()
    {
        return $this->datecreation;

    }

    // Setteurs

    public function setId(int $id)
    {
        $this->id = $id;
    }
    /* public function setTitre(string $titre)
    {
        $this->titre = $titre;
    } */
    public function setDescription(string $description)
    {
        $this->description = $description;
    }
    /* public function setPriorite(string $priorite)
    {
        $this->priorite = $priorite;
    } */
    /* public function setStatut(string $statut)
    {
        $this->statut = $statut;
    } */
    public function setDatecreation(string $datecreation)
    {
        $this->datecreation = $datecreation;
    }


    public function afficheTicket(): void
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
        echo "<td>" . htmlspecialchars($this->priorite) . "</td>";
        echo "<td>" . htmlspecialchars($this->statut) . "</td>";
        echo "<td>" . htmlspecialchars($this->datecreation) . "</td>";
        echo "</tr>";

        echo "</table>";
    }

    public function changerTitre(string $newTitre): void
    {
        $this->titre = $newTitre;
    }

    public function changerPriorite(string $newPriorite): void
    {
        $prioritesAutorise = [
            "basse",
            "normale",
            "haute",
            "critique"
            ];

            if (! in_array ( $newPriorite , $prioritesAutorise , true )) {
                throw new InvalidArgumentException 
                (
                "Priorite invalide ."
                );
            }

        $this->priorite = $newPriorite;
    }

    public function changerStatut(string $newStatut): void
    {
        $statutAutorise = [
            "Ouvert",
            "En_cours",
            "Fermer"
            ];

            if (! in_array ( $newStatut , $statutAutorise , true )) {
                throw new InvalidArgumentException (
                "Statut invalide ."
                );
            }

        $this->statut = $newStatut;
    }

    public function fermer(): void
    {
        $this->statut = "Fermer";
    }
}

?>