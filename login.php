<?php

require_once __DIR__ . "/vendor/autoload.php";

use App\depot\DepotUtilisateurMySQL;
use App\services\AuthService;

session_start();

if (!isset($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}


// Traitement du formulaire
$erreur = "";


if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $jeton = $_POST['csrf_token'] ?? '';

    if (!is_string($jeton) || !hash_equals($_SESSION['csrf_token'], $jeton)) {

        $erreur = "Requête invalide. Veuillez réessayer.";

    } else {

        $email = trim($_POST['email'] ?? '');
        $motDePasse = $_POST['password'] ?? '';

        $repository = new DepotUtilisateurMySQL();
        $authService = new AuthService($repository);

        $utilisateur = $authService->authentifier($email, $motDePasse);

        if ($utilisateur !== null) {

            session_regenerate_id(true);

            $_SESSION['user'] = [
                'id' => $utilisateur['id'],
                'firstname' => $utilisateur['firstname'],
                'lastname' => $utilisateur['lastname'],
                'email' => $utilisateur['email'],
                'role' => $utilisateur['role']
            ];

            header("Location: index.php");
            exit;

        } else {
            $erreur = "Adresse e-mail ou mot de passe incorrect.";
        }
    }
}


?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Connexion</title>
</head>
<body>

    <h1>Connexion</h1>

    <?php if ($erreur !== ""): ?>
        <p><?= htmlspecialchars($erreur) ?></p>
    <?php endif; ?>

    <form method="POST" action="">
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>">

        <label for="email">Adresse e-mail :</label>
        <input type="email" name="email" id="email" required>

        <br><br>

        <label for="password">Mot de passe :</label>
        <input type="password" name="password" id="password" required>

        <br><br>

        <button type="submit">Se connecter</button>

    </form>

</body>
</html>

<?php 
require_once __DIR__ . "/templates/footer.php";
?>
