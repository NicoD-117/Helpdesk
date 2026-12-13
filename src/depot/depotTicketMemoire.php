
<?php

//namespace App\depot;

use App\entite\Ticket;
use InvalidArgumentException;

class DepotTicketMemoire
{
    private array $tickets = [];
    private int $prochainId = 1;

    public function save(Ticket $ticket): Ticket
    {
        if ($ticket->getId() === null) {
            $ticket->setId($this->prochainId++);
        }

        $this->tickets[$ticket->getId()] = $ticket;

        return $ticket;
    }

    public function findById(int $id): ?Ticket
    {
        if ($id <= 0) {
            throw new InvalidArgumentException("Identifiant invalide.");
        }

        return $this->tickets[$id] ?? null;
    }

    public function findAll(): array
    {
        return $this->tickets;
    }

    public function delete(int $id): bool
    {
        if (!isset($this->tickets[$id])) {
            return false;
        }

        unset($this->tickets[$id]);

        return true;
    }
}
?>
