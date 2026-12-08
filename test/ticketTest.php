<?php 

require_once __DIR__ . "/../src/entite/ticket.php";

require_once __DIR__ . "/../templates/header.php";

?>

<main>
    <?php 
        $ticket1 = new Ticket(
            "1",
            "Ordinateur ne démarre plus",
            "Lorem ipsum dolor sit amet consectetur adipisicing elit. Nemo, velit quasi earum rerum dignissimos blanditiis officia iusto animi repudiandae, molestias nulla? Delectus, sint iure! Harum, nam? Nam atque tempore quis? ", 
            "haute",
            "10/05/2025"            
        );

        $ticket2 = new Ticket(
            "2",
            "Problème de connexion Wi-Fi",
            "Lorem ipsum dolor sit amet consectetur adipisicing elit. Nemo, velit quasi earum rerum dignissimos blanditiis officia iusto animi repudiandae, molestias nulla? Delectus, sint iure! Harum, nam? Nam atque tempore quis? ", 
            "normale",
            "10/11/2026"            
        );

        $ticket3 = new Ticket(
            "3",
            "Accès à la messagerie impossible",
            "Lorem ipsum dolor sit amet consectetur adipisicing elit. Nemo, velit quasi earum rerum dignissimos blanditiis officia iusto animi repudiandae, molestias nulla? Delectus, sint iure! Harum, nam? Nam atque tempore quis? ", 
            "critique",
            "05/12/2026"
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

    ?>
</main>

<?php  

require_once __DIR__ . "/../templates/footer.php";

?>