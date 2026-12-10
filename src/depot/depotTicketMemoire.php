<?php 

namespace App\depot;

use App\entite\Ticket;
use InvalidArgumentException;


class DepotTicketMemoire implements depotTicketInterface
{

    private array $tickets = [];

    public function save ( Ticket $ticket ): Ticket
    {
        $this->tickets[$ticket->getId()] = $ticket;
        return $ticket;
    }

    public function findById(int $id): ? Ticket
    {
        if ( $id <= 0 ) {
            throw new InvalidArgumentException ( // L'identifiant transmis ne respecte pas les règles (par exemple 0 ou -5)
                " Identifiant invalide "
            );
        }
        return $this->tickets[$id] ?? null;
    }

    public function findAll(): array
    {
        return $this->tickets;
    }

    public function delete(int $id): bool
    {
        if (isset($this->tickets[$id]))
            {
                unset($this->tickets[$id]);
                return true;
            } else {
                return false;
            }
    }

}

?>