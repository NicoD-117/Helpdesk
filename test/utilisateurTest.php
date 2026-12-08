<?php 

require_once __DIR__ . "/../src/contrat/interfaceAssignable.php";
require_once __DIR__ . "/../src/entite/utilisateur.php";
require_once __DIR__ . "/../src/entite/technicien.php";

require_once __DIR__ . "/../templates/header.php";

?>

<main>
    <?php 

        $utilisateur1 = new Utilisateur(
            "1",
            "Martin",
            "Jean", 
            "martin@jean.fr"
        );

        $technicien1 = new Technicien(
            "1",
            "Dupont",
            "Valentin", 
            "dupont@valentin.fr",
            "Surface"
        );

        $utilisateur1->afficheUtilisateur();
        $technicien1->afficheUtilisateur();

    ?>
</main>

<?php  

require_once __DIR__ . "/../templates/footer.php";

?>