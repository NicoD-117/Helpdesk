<?php 
require_once __DIR__ . "/../vendor/autoload.php";
require_once __DIR__ . "/../templates/header.php";

use App\entite\Client;
use App\entite\Ticket;
use App\entite\Technicien;
use App\entite\Commentaire;
use App\contrat\interfaceNotifiable;
use App\depot\depotTicketInterface;
use App\depot\depotTicketMemoire;
use App\services\TicketService;
use App\controleurs\TicketControleur;
use App\exceptions\TicketAlreadyClosedException;
use App\exceptions\TicketNotFoundException;

function displayNotification(interfaceNotifiable $item): void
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
        
        echo " <br> ---------------------- <br>";
        $depot1 = new DepotTicketMemoire();
        $depot1->save($ticket1);
        echo "depot 1 : avec ticket 1 <br>";
        echo "<pre>";
        print_r($depot1->findById(1));
        echo "</pre>";
        $depot1->save($ticket2);
        $depot1->save($ticket3);
        echo "depot 1 : avec ticket 1 + 2 + 3 <br>";
        echo "<pre>";
        print_r($depot1->findAll());
        echo "</pre>";
        echo " <br> ---------------------- <br>";
        echo "depot 1 : avec ticket inexistant <br>";
        var_dump($depot1->findById(5));
        echo " <br> ---------------------- <br>";
        echo "depot 1 : suppression ticket 3 <br>";
        $depot1->delete(3);
        echo "<pre>";
        print_r($depot1->findAll());
        echo "</pre>";
        echo " <br> ---------------------- <br>";
        echo "depot 1 : suppression ticket inexistant <br>";
        var_dump($depot1->delete(3));
        
        echo " <br> ---------------------- <br>";
        echo "depot 2 : création ticket avec ticketService <br>";
        $depot2 = new DepotTicketMemoire();
        $serviceTest = new TicketService($depot2);

        $ticket4 = $serviceTest->creerTicket(
            "Problème 4",
            "Blablablablabalblablablablabbalbla",
            "normale",
            $client1
        );
        //$depot2->save($ticket4);
        echo "<pre>";
        print_r($serviceTest->getTicket(1));
        echo "</pre>";
        echo " <br> ---------------------- <br>";
        echo "depot 2 : ajout de ticket + getAll <br>";
        $depot2->save($ticket2);
        $depot2->save($ticket3);
        echo "<pre>";
        print_r($serviceTest->getAllTickets());
        echo "</pre>";
        echo " <br> ---------------------- <br>";
        echo "depot 2 : fermer ticket <br>";
        $serviceTest->closeTicket(2);
        echo "<pre>";
        print_r($serviceTest->getAllTickets());
        echo "</pre>";
        //$serviceTest->closeTicket(2);
        echo " <br> ---------------------- <br>";
        echo "depot 2 : supprimer ticket <br>";
        $serviceTest->deleteTicket(3);
        echo "<pre>";
        print_r($serviceTest->getAllTickets());
        echo "</pre>";
        //$serviceTest->deleteTicket(3);
        echo " <br> ---------------------- <br>";
        echo "Test controleur : index <br>";

        /* $depot3 = new DepotTicketMemoire();
        $serviceTest2 = new TicketService($depot3); */
        $controleur = new TicketControleur($serviceTest);
        echo "<pre>";
        print_r($controleur->index());
        echo "</pre>";
        echo " <br> ---------------------- <br>";
        echo "Test controleur : afficherDetail <br>";
        try {
            echo "<pre>";
            //print_r($controleur->afficherDetail(1));
            print_r($controleur->afficherDetail(999));
            echo "</pre>";
        } catch (TicketNotFoundException $e) {
            echo $e->getMessage();
        }
        echo " <br> ---------------------- <br>";
        echo "Test controleur : créer ticket <br>";
        $controleur->creerTicket(
            "ticket 5",
            "wdnkjsdtwngjwrwdgtdgg",
            "haute",
            $client1
        );
        echo "<pre>";
        print_r($controleur->index());
        echo "</pre>";
        echo " <br> ---------------------- <br>";
        echo "Test controleur : fermer ticket <br>";
        $controleur->fermerTicket(2);
        echo "<pre>";
        print_r($controleur->index());
        echo "</pre>";
        
        
        
        



    ?>
</main>

<?php  

require_once __DIR__ . "/../templates/footer.php";

?>