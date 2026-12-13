<?php

require_once __DIR__ . "/../vendor/autoload.php";

use App\depot\DepotTicketMySQL;
use App\services\TicketService;
use App\controleurs\TicketControleur;

// Simulation de connexion du premier utilisateur
session_start();

$_SESSION['user'] = [
    'id' => 1
];

// Instanciation des objets
$repository = new DepotTicketMySQL();
$ticketService = new TicketService($repository);
$ticketControleur = new TicketControleur($ticketService);

// Test 1 : accès au ticket de l'utilisateur 1
try {
    $ticket = $ticketControleur->afficherDetail(4);
    echo "Accès autorisé au ticket : ";
    var_dump($ticket);

} catch (RuntimeException $e) {
    echo "Erreur : " . $e->getMessage();
} 

// Test 2 : accès au ticket de l'utilisateur 2
try {
    $ticket = $ticketControleur->afficherDetail(5);
    echo "Accès autorisé au ticket : ";
    var_dump($ticket);

} catch (RuntimeException $e) {
    echo "Erreur : " . $e->getMessage();
}

?>