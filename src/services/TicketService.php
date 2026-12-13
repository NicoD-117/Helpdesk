<?php 

namespace App\services;

use App\depot\depotTicketInterface;
use App\entite\Ticket;
use App\entite\Client;
use InvalidArgumentException;
use App\exceptions\TicketNotFoundException;
use App\exceptions\TicketAlreadyClosedException;

class TicketService
{
    public function __construct (
        private depotTicketInterface $repository
    ) {
    }

    public function creerTicket(
        string $titre,
        string $description,
        string $priorite,
        Client $client
    ): Ticket
    {
        if(trim($titre) === '')
        {
            throw new InvalidArgumentException ("Titre invalide");
        }

        if(strlen(trim($description)) < 10)
        {
            throw new InvalidArgumentException ("La description est trop courte");
        }

        $prioritesAutorisees = [
            "basse",
            "normale",
            "haute",
            "critique"
        ];

        if (!in_array($priorite, $prioritesAutorisees, true)) {
            throw new InvalidArgumentException("Priorité invalide.");
        }

        $ticket = new Ticket(
            $titre,
            $description,
            $priorite,
            $client
        );

        $this->repository->create($ticket);
        return $ticket;        
    }

    public function getTicket(int $id): array
    {

    $idValide = $this->repository->findById($id);

        if($idValide === null)
        {
            throw new TicketNotFoundException (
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

        if ($ticket['status'] === "closed") {
            throw new TicketAlreadyClosedException("Ticket déjà fermé.");
        }

        if (!$this->repository->close($id)) {
            throw new TicketNotFoundException("Impossible de fermer le ticket.");
        }
    }

    public function deleteTicket(int $id): bool
    {
        $verifDelete = $this->repository->delete($id);

        if($verifDelete === false)
        {
            throw new TicketNotFoundException (
            " Ticket introuvable"
            );
        }
        return $verifDelete;
    }


}

?>