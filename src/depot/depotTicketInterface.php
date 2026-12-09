<?php 

namespace App\depot;

use App\entite\Ticket;

interface depotTicketInterface
{
    
    public function save ( Ticket $ticket ): Ticket;
    
    public function findById (int $id): ? Ticket ;

    public function findAll (): array ;

    public function delete (int $id): bool ;

}

?>