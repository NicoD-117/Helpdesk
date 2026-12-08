<?php 

class Utilisateur
{

    protected int $id;
    protected string $nom;
    protected string $prenom;
    protected string $email;
    protected string $role;

    public function __construct(

        int $id,
        string $nom,
        string $prenom,
        string $email,
        //string $role
    ) {
        $this->id = $id;
        $this->nom = $nom;
        $this->prenom = $prenom;
        $this->email = $email;
        $this->role = "troufion";
    }

    // GETTEURS

    public function getId(): int
    {
        return $this->id;

    }
    public function getNom()
    {
        return $this->nom;

    }
    public function getPrenom()
    {
        return $this->prenom;

    }
    public function getEmail()
    {
        return $this->email;

    }
    public function getRole()
    {
        return $this->role;

    }

    // SETTEURS



    public function afficheUtilisateur(): void
    {
        echo "<table class='table-tickets'>";

        echo "<tr>";
        echo "<td>" . htmlspecialchars($this->nom) . "</td>";
        echo "<td>" . htmlspecialchars($this->prenom) . "</td>";
        echo "<td>" . htmlspecialchars($this->email) . "</td>";
        echo "<td>" . htmlspecialchars($this->role) . "</td>";
        echo "</tr>";

        echo "</table>";
    }

    public function changerRole(string $newRole): void
    {
        $rolesAutorise = [
            "collaborateur",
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
    }

    
}

?>