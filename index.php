<?php 

require_once __DIR__ . "/src/ticket.php";

require_once __DIR__ . "/templates/header.php";

?>

<body>
    <?php 
        $ticket1 = new Ticket(
            "1",
            "Problème 1",
            "Lorem ipsum dolor sit amet consectetur adipisicing elit. Nemo, velit quasi earum rerum dignissimos blanditiis officia iusto animi repudiandae, molestias nulla? Delectus, sint iure! Harum, nam? Nam atque tempore quis? ", 
            "Normal",
            "10/05/2025"            
        );

        $ticket2 = new Ticket(
            "2",
            "Problème 2",
            "Lorem ipsum dolor sit amet consectetur adipisicing elit. Nemo, velit quasi earum rerum dignissimos blanditiis officia iusto animi repudiandae, molestias nulla? Delectus, sint iure! Harum, nam? Nam atque tempore quis? ", 
            "Urgent",
            "10/11/2026"            
        );

        $ticket1->afficheTicket();
        $ticket2->afficheTicket();
        $ticket1->changerTitre("Problèmes imprimante");
        $ticket2->changerPriorite("haute");
        $ticket2->fermer();
        $ticket1->afficheTicket();
        $ticket2->afficheTicket();


/* $chemin = __DIR__ . "/src/ticket.php";

var_dump($chemin);
var_dump(file_exists($chemin)); */

    ?>
</body>

<?php  

require_once __DIR__ . "/templates/footer.php";

?>