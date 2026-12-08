<?php 

require_once __DIR__ . "/../src/contrat/interfaceAssignable.php";
require_once __DIR__ . "/../src/entite/ticket.php";
require_once __DIR__ . "/../src/entite/utilisateur.php";
require_once __DIR__ . "/../src/entite/technicien.php";

require_once __DIR__ . "/../templates/header.php";

?>

<main>
    <?php 
        $ticket1 = new Ticket(
            "1",
            "Ordinateur ne démarre plus",
            "Lorem ipsum dolor sit amet consectetur adipisicing elit. Nemo, velit quasi earum rerum dignissimos blanditiis officia iusto animi repudiandae, molestias nulla? Delectus, sint iure! Harum, nam? Nam atque tempore quis? ", 
            "haute",
            "10/05/2025",
            //$this->createur

        );

        $ticket2 = new Ticket(
            "2",
            "Problème de connexion Wi-Fi",
            "Lorem ipsum dolor sit amet consectetur adipisicing elit. Nemo, velit quasi earum rerum dignissimos blanditiis officia iusto animi repudiandae, molestias nulla? Delectus, sint iure! Harum, nam? Nam atque tempore quis? ", 
            "normale",
            "10/11/2026",
            //$this->createur

        );

        $ticket3 = new Ticket(
            "3",
            "Accès à la messagerie impossible",
            "Lorem ipsum dolor sit amet consectetur adipisicing elit. Nemo, velit quasi earum rerum dignissimos blanditiis officia iusto animi repudiandae, molestias nulla? Delectus, sint iure! Harum, nam? Nam atque tempore quis? ", 
            "critique",
            "05/12/2026",
            //$this->createur

        );

        $technicien1 = new Technicien(
            "1",
            "Dupont",
            "Valentin", 
            "dupont@valentin.fr",
            "Surface"
        );

        $ticket1->afficheTicket();
        $ticket2->afficheTicket();
        $ticket3->afficheTicket();
        $ticket3->changerTitre("Problèmes imprimante");
        $ticket2->changerPriorite("haute");
        $ticket1->fermer();
        $ticket1->afficheTicket();
        $ticket2->afficheTicket();
        $ticket3->afficheTicket();
        echo $ticket1->getTitre();
        $technicien1->afficheUtilisateur();
        echo " <br> ---------------------- <br>";
        var_dump($ticket1->getTechnicienAssigne());
        $ticket1->assignerA($technicien1);
        echo " <br> ---------------------- <br>";
        var_dump($ticket1->getTechnicienAssigne());
        echo " <br> ---------------------- <br>";
        $ticket1->desattribuer();
        var_dump($ticket1->getTechnicienAssigne());


    ?>
</main>

<?php  

require_once __DIR__ . "/../templates/footer.php";

?>