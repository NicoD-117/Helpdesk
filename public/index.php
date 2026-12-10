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

    $depot = new DepotTicketMemoire();
    $service = new TicketService($depot);
    $controleur = new TicketControleur($service);

    $client1 = $client1 = new Client(
        1,
        "Martin",
        "Jean", 
        "martin@jean.fr"
    );

    $ticket1 = $controleur->creerTicket(
        "Écran noir au démarrage",
        "wdnkjsdtwngjwrwdgtdgg",
        "haute",
        $client1
    );

    $ticket2 = $controleur->creerTicket(
        "Problème de messagerie",
        "gtxfjfuklhjbkihghdrtfyg",
        "normale",
        $client1
    );

    echo " <br> ---------------------- <br>";
    echo "Test : créer client + ticket + affichage <br>";
    
    $listeTickets = $controleur->index();
    
    echo "<pre>";
    print_r($listeTickets);
    echo "</pre>";
    
    echo " <br> ---------------------- <br>";
    echo "Test : affichage ticket 1 <br>";

    $idTicket1 = $ticket1->getId();
    $detailTicket1 = $controleur->afficherDetail($idTicket1);
    
    echo "<pre>";
    print_r($detailTicket1);
    echo "</pre>";
    
    echo " <br> ---------------------- <br>";
    echo "Test : fermer ticket 1 <br>";

    $idTicket1 = $ticket1->getId();
    $controleur->fermerTicket($idTicket1);

    echo "<pre>";
    print_r($listeTickets);
    echo "</pre>";

    echo " <br> ---------------------- <br>";
    echo "Test : statut ticket 1 <br>";

    $statutTicket1 = $ticket1->getStatut();

    echo $statutTicket1;

    echo " <br> ---------------------- <br>";
    echo "Test : vérif fermer ticket 1 <br>";

    try {
        $controleur->fermerTicket($idTicket1);
    } catch (TicketAlreadyClosedException $e) {
        echo $e->getMessage();
    }


    ?>
</main>

<?php  

require_once __DIR__ . "/../templates/footer.php";

?>