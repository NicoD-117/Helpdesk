<?php 

namespace App\controleurs;

use App\services\TicketService;
use App\entite\Ticket;
use App\entite\Client;
use App\exceptions\TicketNotFoundException;
use App\exceptions\TicketAlreadyClosedException;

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

    public function afficherDetail(int $id): Ticket
    {
        return $this->ticketService->getTicket($id);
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