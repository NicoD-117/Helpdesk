<?php 

namespace App\depot;

use App\entite\Ticket;


interface depotTicketInterface
{
    
    public function create( Ticket $ticket ): Ticket;
    
    public function findById (int $id): ? array ;

    public function findAll (): array ;

    public function findByUserId(int $user_id): array;

    public function update(Ticket $ticket): Ticket;

    public function close(int $id): bool;

    public function delete (int $id): bool ;

}

?>