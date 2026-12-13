<?php 

namespace App\controleurs;

use App\services\TicketService;
use App\entite\Ticket;
use App\entite\Client;

class TicketControleur
{
    public function __construct (
        private TicketService $ticketService
    ) {
    }

    public function index(): array
    {
        return $this->ticketService->getAllTickets();
    }

    public function afficherDetail(int $id): array
    {
        $ticket = $this->ticketService->getTicket($id);

        if ($ticket['user_id'] !== $_SESSION['user']['id']) {
            throw new \RuntimeException("Accès interdit à ce ticket.");
        }

        return $ticket;
    }
    
    public function creerTicket(
            string $titre,
            string $description,
            string $priorite,
            Client $client
        ): Ticket
    {
        return $this->ticketService->creerTicket($titre,$description,$priorite,$client);
    }

    public function fermerTicket(int $id): void
    {
        $this->ticketService->closeTicket($id);
    }
}
?>