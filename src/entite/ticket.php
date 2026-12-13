<?php 

namespace App\entite;

use InvalidArgumentException;
use App\contrat\interfaceNotifiable;

class Ticket implements interfaceNotifiable
{
    protected ?int $id = null;
    protected string $titre;
    protected string $description;
    protected string $priorite;
    protected string $statut;
    protected ?string $datecreation = null;
    private Utilisateur $createur;
    private ?Technicien $technicienAssigne = null;
    private array $listeCommentaires = [];

    public function __construct(
        string $titre,
        string $description,
        string $priorite,
        //string $statut,
        //string $datecreation,
        Utilisateur $createur

    ) {
        $this->titre = $titre;
        $this->description = $description;
        $this->priorite = $priorite;
        $this->statut = "Ouvert";
        //$this->datecreation = $datecreation;
        $this->createur = $createur;
    }

    // Getteurs

    public function getId(): ? int
    {
        return $this->id;

    }
    public function getTitre(): string
    {
        return $this->titre;

    }
    public function getDescription(): string
    {
        return $this->description;

    }
    public function getPriorite(): string
    {
        return $this->priorite;

    }
    public function getStatut(): string
    {
        return $this->statut;

    }
    public function getDateCreation(): ? string
    {
        return $this->datecreation;

    }
    public function getTechnicienAssigne(): Technicien | null
    {
        return $this->technicienAssigne;
    }
    public function getCreateur(): Utilisateur
    {
        return $this->createur;
    }
    public function getNotificationMessage (): string
    {
        return "Le ticket #" . $this->getId() . " \"" . $this->getTitre() . "\" est actuellement " . $this->getStatut();
    }

    // Setteurs

    public function setId(int $id): void
    {
        $this->id = $id;
    }
    /* public function setTitre(string $titre)
    {
        $this->titre = $titre;
    } */
    public function setDescription(string $description): void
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
    public function setDatecreation(string $dateCreation): void
    {
        $this->datecreation = $dateCreation;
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
        echo "<td>" . htmlspecialchars((string) $this->id, ENT_QUOTES, 'UTF-8') . "</td>";
        echo "<td>" . htmlspecialchars($this->titre, ENT_QUOTES, 'UTF-8') . "</td>";
        echo "<td>" . htmlspecialchars($this->description, ENT_QUOTES, 'UTF-8') . "</td>";
        echo "<td>" . htmlspecialchars($this->priorite, ENT_QUOTES, 'UTF-8') . "</td>";
        echo "<td>" . htmlspecialchars($this->statut, ENT_QUOTES, 'UTF-8') . "</td>";
        echo "<td>" . htmlspecialchars($this->datecreation ?? "", ENT_QUOTES, 'UTF-8') . "</td>";
        echo "<td>" . htmlspecialchars($this->createur->getNom(), ENT_QUOTES, 'UTF-8') . "</td>";
        if (isset($this->technicienAssigne)) {
            echo "<td>" . htmlspecialchars($this->technicienAssigne->getNom(), ENT_QUOTES, 'UTF-8') . "</td>";
        } else {
            echo "<td> Technicien non assigné </td>";
        }
        echo "</tr>";

        echo "</table>";
    }

    public function changerTitre(string $newTitre): void
    {
        $this->titre = $newTitre;
    }

    public function changerDescription(string $newDescription): void
    {
        $this->description = $newDescription;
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
            "En_attente",
            "Fermé"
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
        $this->statut = "Fermé";
    }

    public function assignerA(Technicien $technicien): void
    {
        $this->technicienAssigne = $technicien;
    }

    public function desattribuer(): void
    {
        $this->technicienAssigne = null;
    }

    public function ajoutCommentaire(Commentaire $commentaire): void
    {
        array_push($this->listeCommentaires, $commentaire);
    }

    public function getCommentaires(): array
    {
        return $this->listeCommentaires;
    }
}

?>