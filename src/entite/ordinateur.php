<?php 

namespace App\entite;

class Ordinateur 
{
    private int $id;
    private string $marque;
    private string $modele;
    private bool $fonctionne;
    private string $dateachat;

    public function __construct(
        int $id,
        string $marque,
        string $modele,
        //bool $fonctionne,
        string $dateachat

    ) {
        $this->id = $id;
        $this->marque = $marque;
        $this->modele = $modele;
        $this->fonctionne = true;
        $this->dateachat = $dateachat;
    }

    // Getteurs

    public function getId()
    {
        return $this->id;

    }
    public function getmarque()
    {
        return $this->marque;

    }
    public function getmodele()
    {
        return $this->modele;

    }
    public function getfonctionne()
    {
        return $this->fonctionne;

    }
    public function getdateachat()
    {
        return $this->dateachat;

    }

    // Setteurs

    public function setId(int $id)
    {
        $this->id = $id;
    }
    /* public function setmarque(string $marque)
    {
        $this->marque = $marque;
    } */
    public function setmodele(string $modele)
    {
        $this->modele = $modele;
    }
    /* public function setfonctionne(string $fonctionne)
    {
        $this->fonctionne = $fonctionne;
    } */
    public function setdateachat(string $dateachat)
    {
        $this->dateachat = $dateachat;
    }


    public function afficheOrdinateur(): void
    {
        /* echo $this->id . "<br>";
        echo $this->marque . "<br>";
        echo $this->modele . "<br>";
        echo $this->fonctionne . "<br>";
        echo $this->dateachat . "<br>";
        echo "----------------------------- <br>"; */
        echo "<table class='table-tickets'>";

        echo "<tr>";
        echo "<td>" . htmlspecialchars($this->id) . " || </td>";
        echo "<td>" . htmlspecialchars($this->marque) . " || </td>";
        echo "<td>" . htmlspecialchars($this->modele) . " || </td>";
        echo "<td>" . htmlspecialchars($this->fonctionne) . " || </td>";
        echo "<td>" . htmlspecialchars($this->dateachat) . " || </td>";
        echo "</tr>";

        echo "</table>";
    }

    public function changerMarque(string $newmarque): void
    {
        $this->marque = $newmarque;
    }

    public function estOperationnel($priorite):string
    {
        if ($this->fonctionne == true)
        {
            return "L'ordinateur est opérationnel";
        } else {
            return "L'ordinateur n'est pas opérationnel";
        };
    }

    public function horsService()
    {
        $this->fonctionne == false;
    }
}
?>