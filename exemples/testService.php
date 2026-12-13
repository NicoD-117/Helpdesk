
<?php

require_once __DIR__ . "/../vendor/autoload.php";

use App\entite\Client;
use App\services\TicketService;
use App\depot\DepotTicketMySQL;
use App\Database\Database;

// Connexion à la base
$pdo = Database::getConnection();

// Récupération du client existant
$query = $pdo->prepare("SELECT * FROM users WHERE id = :id");
$query->bindValue(":id", 1, PDO::PARAM_INT);
$query->execute();

$utilisateur = $query->fetch(PDO::FETCH_ASSOC);

if ($utilisateur === false) {
    die("Utilisateur introuvable.");
}

$client = new Client(
    $utilisateur['lastname'],
    $utilisateur['firstname'],
    $utilisateur['email']
);

$client->setId((int) $utilisateur['id']);

// Injection du repository dans le service
$depot = new DepotTicketMySQL();
$service = new TicketService($depot);


// Test 1 : création valide
try {
    $ticket = $service->creerTicket(
        "Test Service",
        "Description validé",
        "normale",
        $client
    );

    echo "Test 1 réussi : ticket créé.<br>";

} catch (Exception $e) {
    echo "Test 1 échoué : " . $e->getMessage() . "<br>";
}

// Test 2 : titre vide
try {
    $service->creerTicket(
        "",
        "Description validé",
        "normale",
        $client
    );

    echo "Test 2 échoué.<br>";

} catch (InvalidArgumentException $e) {
    echo "Test 2 réussi : " . $e->getMessage() . "<br>";
}

// Test 3 : description trop courte
try {
    $service->creerTicket(
        "Test description",
        "Court",
        "normale",
        $client
    );

    echo "Test 3 échoué.<br>";

} catch (InvalidArgumentException $e) {
    echo "Test 3 réussi : " . $e->getMessage() . "<br>";
}

// Test 4 : priorité inconnue
try {
    $service->creerTicket(
        "Test priorité",
        "Description validé",
        "inconnue",
        $client
    );

    echo "Test 4 échoué.<br>";

} catch (InvalidArgumentException $e) {
    echo "Test 4 réussi : " . $e->getMessage() . "<br>";
}

?>