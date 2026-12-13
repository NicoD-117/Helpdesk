<?php

namespace App\depot;

use App\Database\Database;
use App\entite\Ticket;
use PDO;
use InvalidArgumentException;
use LogicException;

class DepotTicketMySQL implements depotTicketInterface
{
    private PDO $pdo;

    public function __construct()
    {
        $this->pdo = Database::getConnection();
    }

    public function findAll(): array
    {
        $query = $this->pdo->prepare("SELECT * FROM tickets ORDER BY created_at DESC");
        $query->execute();
        $totalTickets = $query->fetchAll(PDO::FETCH_ASSOC);

        return $totalTickets;
    }

    public function findById(int $id) : ? array
    {
        $query = $this->pdo->prepare("SELECT * FROM tickets WHERE id = :id");
        $query->bindValue(":id", $id, PDO::PARAM_INT);
        $query->execute();

        $resultat = $query->fetch(PDO::FETCH_ASSOC);

        
        if ($resultat !== false)
        {
            return $resultat;

        } else {

            return null;
        
        }
    }

    public function findByUserId(int $user_id) : array
    {
        $query = $this->pdo->prepare("SELECT * FROM tickets WHERE user_id = :user_id");
        $query->bindValue(":user_id", $user_id, PDO::PARAM_INT);
        $query->execute();

        $ticketsUtilisateur = $query->fetchAll(PDO::FETCH_ASSOC);

        return $ticketsUtilisateur;
        
    }

    public function create(Ticket $ticket): Ticket
    {
        $userId = $ticket->getCreateur()->getId();

        if ($userId === null) {
            throw new LogicException("L'utilisateur doit être enregistré avant de créer un ticket.");
        }

        $priorites = [
            "basse" => "low",
            "normale" => "normal",
            "haute" => "high",
            "critique" => "urgent"
        ];

        $priorite = $priorites[$ticket->getPriorite()] ?? null;

        if ($priorite === null) {
            throw new InvalidArgumentException("Priorité invalide.");
        }

        $query = $this->pdo->prepare(
            "INSERT INTO tickets (title, description, priority, status, user_id)
            VALUES (:title, :description, :priority, :status, :user_id)"
        );

        $query->bindValue(":title", $ticket->getTitre());
        $query->bindValue(":description", $ticket->getDescription());
        $query->bindValue(":priority", $priorite);
        $query->bindValue(":status", "open");
        $query->bindValue(":user_id", $userId, PDO::PARAM_INT);

        $query->execute();

        $id = (int) $this->pdo->lastInsertId();
        $ticket->setId($id);

        return $ticket;
    }

    public function update(Ticket $ticket): Ticket
    {
        $priorites = [
            "basse" => "low",
            "normale" => "normal",
            "haute" => "high",
            "critique" => "urgent"
        ];

        $statuts = [
            "Ouvert" => "open",
            "En_cours" => "in_progress",
            "En_attente" => "waiting",
            "Fermé" => "closed"
        ];

        $id = $ticket->getId();

        if ($id === null) {
            throw new LogicException("Le ticket doit posséder un identifiant.");
        }

        $priorite = $priorites[$ticket->getPriorite()] ?? null;
        $statut = $statuts[$ticket->getStatut()] ?? null;

        if ($priorite === null || $statut === null) {
            throw new InvalidArgumentException("Priorité ou statut invalide.");
        }

        $query = $this->pdo->prepare("UPDATE tickets SET title = :title, description = :description, priority = :priority, status = :status WHERE id = :id");

        $query->bindValue(":title", $ticket->getTitre());
        $query->bindValue(":description", $ticket->getDescription());
        $query->bindValue(":priority", $priorite);
        $query->bindValue(":status", $statut);
        $query->bindValue(":id", $id, PDO::PARAM_INT);

        $query->execute();

        return $ticket;
    }

    public function close(int $id): bool
    {
        $query = $this->pdo->prepare("UPDATE tickets SET status = :status WHERE id = :id");

        $query->bindValue(":status", "closed");
        $query->bindValue(":id", $id, PDO::PARAM_INT);

        $query->execute();

        return $query->rowCount() > 0;
    }

    public function delete(int $id): bool
    {
        $query = $this->pdo->prepare(
            "DELETE FROM tickets WHERE id = :id"
        );

        $query->bindValue(":id", $id, PDO::PARAM_INT);
        $query->execute();

        return $query->rowCount() > 0;
    }



}

?>