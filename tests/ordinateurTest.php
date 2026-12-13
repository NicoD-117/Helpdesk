<?php 

require_once __DIR__ . "/../src/entite/ordinateur.php";

require_once __DIR__ . "/../templates/header.php";

?>

<main>
    <?php 
        $ordinateur1 = new Ordinateur(
            "1",
            "HP",
            "Modèle 1",
            "10/05/2025"            
        );

        $ordinateur2 = new Ordinateur(
            "2",
            "Apple",
            "Modème 2",
            "10/11/2026"            
        );

        $ordinateur1->afficheOrdinateur();
        $ordinateur2->afficheOrdinateur();
        //$ordinateur1->estOperationnel();
        $ordinateur2->horsService();
        $ordinateur1->afficheOrdinateur();
        $ordinateur2->afficheOrdinateur();

    ?>
</main>

<?php  

require_once __DIR__ . "/../templates/footer.php";

?>