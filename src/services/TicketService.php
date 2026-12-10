<?php 

namespace App\services;

use App\depot\depotTicketInterface;
use App\entite\Ticket;
use App\entite\Client;
use InvalidArgumentException;
use RuntimeException;

class TicketService
{
    public function __construct (
        private depotTicketInterface $repository
    ) {
    }

    private int $prochainId = 1;

    public function creerTicket(
        string $titre,
        string $description,
        string $priorite,
        Client $client
    ): Ticket
    {
        if(trim($titre) === '')
        {
            throw new InvalidArgumentException (
            " Titre invalide "
            );
        }

        if(trim($description) === '')
        {
            throw new InvalidArgumentException (
            " Description invalide "
            );
        }

        $ticket = new Ticket(
            $this->prochainId,
            $titre,
            $description,
            $priorite,
            date("d-m-Y H:i:s"),
            $client
        );

        $this->repository->save($ticket);
        $this->prochainId++;
        return $ticket;        
    }

    public function getTicket(int $id): Ticket | null
    {

    $idValide = $this->repository->findById($id);

        if($idValide === null)
        {
            throw new RuntimeException ( // L'identifiant est acceptable, mais le ticket correspondant n'existe pas
            " Identifiant inexistant "
            );
        }
        return $idValide;
    }

    public function getAllTickets(): array
    {
        return $this->repository->findAll();
    }

    public function closeTicket(int $id): void
    {
        $ticket = $this->getTicket($id);

        if($ticket->getStatut() === "Fermé")
        {
            throw new RuntimeException (
            " Ticket déjà fermé "
            );
        }
        $ticket->fermer();
        $this->repository->save($ticket);
    }

    public function deleteTicket(int $id): bool
    {
        $verifDelete = $this->repository->delete($id);

        if($verifDelete === false)
        {
            throw new RuntimeException (
            " Ticket introuvable"
            );
        }
        return $verifDelete;
    }


}

?>