<?php 

require_once __DIR__ . "/../src/contrat/interfaceNotifiable.php";
require_once __DIR__ . "/../src/contrat/interfaceAssignable.php";
require_once __DIR__ . "/../src/entite/ticket.php";
require_once __DIR__ . "/../src/entite/utilisateur.php";
require_once __DIR__ . "/../src/entite/technicien.php";
require_once __DIR__ . "/../src/entite/client.php";
require_once __DIR__ . "/../src/entite/commentaire.php";

require_once __DIR__ . "/../templates/header.php";

function displayNotification(NotifiableInterface $item): void
{
    echo $item->getNotificationMessage() . "<br>";
}

?>

<main>
    <?php 

        $client1 = new Client(
            "1",
            "Martin",
            "Jean", 
            "martin@jean.fr"
        );

        $ticket1 = new Ticket(
            "1",
            "Ordinateur ne démarre plus",
            "Lorem ipsum dolor sit amet consectetur adipisicing elit.", 
            "haute",
            "10/05/2025",
            $client1

        );

        $ticket2 = new Ticket(
            "2",
            "Problème de connexion Wi-Fi",
            "Lorem ipsum dolor sit amet consectetur adipisicing elit.", 
            "normale",
            "10/11/2026",
            $client1

        );

        $ticket3 = new Ticket(
            "3",
            "Accès à la messagerie impossible",
            "Lorem ipsum dolor sit amet consectetur adipisicing elit.", 
            "critique",
            "05/12/2026",
            $client1

        );

        $technicien1 = new Technicien(
            "1",
            "Dupont",
            "Valentin", 
            "dupont@valentin.fr",
            "Ménage"
        );

        $commentaire1 = new Commentaire(
            "1",
            "Test1",
            "Lorem ipsum dolor sit amet consectetur adipisicing elit.", 
            "04/12/2026",
            $ticket1
        );

        $commentaire2 = new Commentaire(
            "2",
            "Test2",
            "Lorem ipsum dolor sit amet consectetur adipisicing elit.", 
            "15/11/2026",
            $ticket3
        );

        $items = [
            $ticket1,
            $ticket2,
            $ticket3,
            $commentaire1,
            $commentaire2
        ];

        echo " Début foreach : <br>";
        foreach ($items as $item) {
            displayNotification($item);
        }

        echo " <br> ---------------------- <br>";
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
        $client1->afficheUtilisateur();
        $technicien1->afficheUtilisateur();
        echo " <br> ---------------------- <br>";
        var_dump($ticket1->getTechnicienAssigne());
        $ticket1->assignerA($technicien1);
        echo " <br> ---------------------- <br>";
        $ticket1->afficheTicket();
        echo " <br> ---------------------- <br>";
        $ticket1->desattribuer();
        var_dump($ticket1->getTechnicienAssigne());
        echo " <br> ---------------------- <br>";
        echo "valeur vide : ";
        var_dump($ticket1->getCommentaires());
        $ticket1->ajoutCommentaire($commentaire1);
        echo " <br> ---------------------- <br>";
        echo "Commentaire 1 : ";
        var_dump($ticket1->getCommentaires());
        $ticket1->ajoutCommentaire($commentaire2);
        echo " <br> ---------------------- <br>";
        echo "Commentaire 2 : ";
        var_dump($ticket1->getCommentaires());
        echo " <br> ---------------------- <br>";
        echo $ticket1->getNotificationMessage();
        echo " <br> ---------------------- <br>";
        displayNotification($ticket1);
        echo " <br> ---------------------- <br>";
        displayNotification($commentaire2);



    ?>
</main>

<?php  

require_once __DIR__ . "/../templates/footer.php";

?>