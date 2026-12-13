
<?php

require_once __DIR__ . "/../vendor/autoload.php";

use App\Database\Database;
use App\entite\Client;
use App\entite\Utilisateur;
use App\entite\Ticket;
use App\depot\DepotTicketMySQL;

// Connexion à la base de données

$pdo = Database::getConnection();


// Récupération de l'utilisateur existant
$query = $pdo->prepare("SELECT * FROM users WHERE id = :id");
$query->bindValue(":id", 1, PDO::PARAM_INT);
$query->execute();

$utilisateur = $query->fetch(PDO::FETCH_ASSOC);

if ($utilisateur === false) {
    die("Utilisateur introuvable.");
}

// Création de l'objet Client
$client = new Client(
    $utilisateur['lastname'],
    $utilisateur['firstname'],
    $utilisateur['email']
);

$client->setId((int) $utilisateur['id']);

// Création du ticket
/* $ticket = new Ticket(
    "Test CRUD",
    "Ticket Test CRUD",
    "normale",
    $client
); */

// Enregistrement en base
$depot = new DepotTicketMySQL();
//$ticketCree = $depot->create($ticket);

$query = $pdo->query("SELECT id FROM tickets ORDER BY id DESC LIMIT 1");
$idTicket = (int) $query->fetchColumn();

$ticketRecupere = $depot->findById($idTicket);

//echo "<br>Ticket créé avec succès. ID : " . $ticketCree->getId();

// Test de récupération par ID

if ($ticketRecupere !== null) {
    echo "<br>Récupération par ID réussie !";
    echo "<br>Titre : " . htmlspecialchars($ticketRecupere['title']);
} else {
    echo "<br>Échec : ticket introuvable.";
}

// Test de récupération de tous les tickets
$tousLesTickets = $depot->findAll();

echo "<br><br>Nombre de tickets : " . count($tousLesTickets);

foreach ($tousLesTickets as $ticket) {
    echo "<br>Id : " . $ticket['id'];
    echo " | Titre : " . htmlspecialchars($ticket['title']);
    echo " | Priorité : " . htmlspecialchars($ticket['priority']);
    echo " | Statut : " . htmlspecialchars($ticket['status']);
}

// Test de récupération des tickets d'un utilisateur
$ticketsUtilisateur = $depot->findByUserId(1);

echo "<br><br>Tickets de l'utilisateur Id 1 : " . count($ticketsUtilisateur);

foreach ($ticketsUtilisateur as $ticket) {
    echo "<br>ID : " . $ticket['id'];
    echo " | Titre : " . htmlspecialchars($ticket['title']);
    echo " | Priorité : " . htmlspecialchars($ticket['priority']);
    echo " | Statut : " . htmlspecialchars($ticket['status']);
}

// Test de modification d'un ticket
$ticketAModifier = $depot->findById($idTicket);

$ticketObjet = new Ticket(
    $ticketAModifier['title'],
    $ticketAModifier['description'],
    "haute",
    $client
);

$ticketObjet->setId((int) $ticketAModifier['id']);
$ticketObjet->changerTitre("Vérif update titre");
$ticketObjet->changerDescription("Vérif update description");

$depot->update($ticketObjet);

// Vérification en base
$ticketModifie = $depot->findById($idTicket);

echo "<br><br>Après modification :";
echo "<br>Titre : " . htmlspecialchars($ticketModifie['title']);
echo "<br>Description : " . htmlspecialchars($ticketModifie['description']);
echo "<br>Priorité : " . htmlspecialchars($ticketModifie['priority']);

// Test de suppression d'un ticket
$/* resultatSuppression = $depot->delete($idTicket);

if ($resultatSuppression) {
    echo "<br><br>Suppression du ticket réussie !";
} else {
    echo "<br><br>Échec de la suppression.";
} */

// Vérification de la suppression
/* $ticketSupprime = $depot->findById($idTicket);

if ($ticketSupprime === null) {
    echo "<br>Vérification réussie : le ticket n'existe plus.";
} else {
    echo "<br>Erreur : le ticket existe toujours.";
} */

// Test identifiant inexistant
$ticketInexistant = $depot->findById(999999);

if ($ticketInexistant === null) {
    echo "<br>Test réussi : ticket inexistant ";
}

$suppressionImpossible = $depot->delete(999999);

if (!$suppressionImpossible) {
    echo "<br>Test réussi : suppression impossible ";
}







?>