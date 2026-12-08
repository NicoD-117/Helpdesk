<?php 

require_once __DIR__ . "/../src/services/helpdeskConfig.php";

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="<?= BASE_URL ?>css/style.css">
    <title>Helpdesk</title>
</head>
<header>
    <h1>Sommaire</h1>
    <nav>
        <ul>
            <li><a href="<?= BASE_URL ?>index.php">Accueil</a></li>
            <li><a href="<?= BASE_URL ?>exemples/demo.php">Démo</a></li>
            <li><a href="<?= BASE_URL ?>test/ticketTest.php">Ticket</a></li>
            <li><a href="<?= BASE_URL ?>test/ordinateurTest.php">Ordinateur</a></li>
            <li><a href="<?= BASE_URL ?>test/utilisateurTest.php">Utilisateur</a></li>
        </ul>
    </nav>
</header>
<body>