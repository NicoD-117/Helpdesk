<?php 

namespace App\entite;

abstract class Utilisateur 
{

    protected ?int $id = null;
    protected string $nom;
    protected string $prenom;
    protected string $email;

    public function __construct(

        string $nom,
        string $prenom,
        string $email
    ) {
        $this->nom = $nom;
        $this->prenom = $prenom;
        $this->email = $email;
    }

    // GETTEURS

    public function getId(): ?int
    {
        return $this->id;

    }
    public function getNom(): string
    {
        return $this->nom;

    }
    public function getPrenom(): string
    {
        return $this->prenom;

    }
    public function getNomComplet(): string
    {
        return $this -> prenom . " " . $this -> nom ;

    }
    public function getEmail(): string
    {
        return $this->email;

    }

    abstract public function getRole(): string;

    // SETTEURS

    public function setId(int $id): void
    {
        $this->id = $id;
    }

    public function afficheUtilisateur(): void
    {
        echo "<table class='table-tickets'>";

        echo "<tr>";
        echo "<td>" . htmlspecialchars($this->nom) . "</td>";
        echo "<td>" . htmlspecialchars($this->prenom) . "</td>";
        echo "<td>" . htmlspecialchars($this->email) . "</td>";
        echo "<td>" . htmlspecialchars($this->getRole()) . "</td>";
        echo "</tr>";

        echo "</table>";
    }

    /* public function changerRole(string $newRole): void
    {
        $rolesAutorise = [
            "client",
            "technicien",
            "admin"
            ];

            if (! in_array ( $newRole , $rolesAutorise , true )) {
                throw new InvalidArgumentException 
                (
                "Role invalide ."
                );
            }

        $this->role = $newRole;
    } */

    
}

?>