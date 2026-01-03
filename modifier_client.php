<?php
session_start();
require '../connexion.php';

// Vérifier que l'ID du client est passé dans l'URL
if (!isset($_GET['id'])) {
  header('Location: gestion_clients.php');
  exit();
}



$id = $_GET['id'];

// Récupérer les infos du client
$stmt = $pdo->prepare("SELECT * FROM clients WHERE id = ?");
$stmt->execute([$id]);
$client = $stmt->fetch();

if (!$client) {
    echo "Client non trouvé.";
    exit();
}

$message = '';

// Traitement du formulaire de modification
if (isset($_POST['modifier'])) {
    // Récupérer et sécuriser les données du formulaire
    $nom = htmlspecialchars(trim($_POST['nom']));
    $email = htmlspecialchars(trim($_POST['email']));

    // Validation simple
    if (empty($nom) || empty($email)) {
        $message = "Tous les champs sont obligatoires.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = "L'adresse email n'est pas valide.";
    } else {
        // Mise à jour en base
        $stmt = $pdo->prepare("UPDATE clients SET nom = ?, email = ? WHERE id = ?");
        $stmt->execute([$nom, $email, $id]);

        $message = "Client modifié avec succès.";
        // Actualiser les données du client après modification
        $stmt = $pdo->prepare("SELECT * FROM clients WHERE id = ?");
        $stmt->execute([$id]);
        $client = $stmt->fetch();
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modifier Client</title>
</head>
<body>

<h2>Modifier Client</h2>

<?php if ($message): ?>
    <p style="color: <?= strpos($message, 'succès') !== false ? 'green' : 'red' ?>;">
        <?= $message ?>
    </p>
<?php endif; ?>

<form method="POST">
    <label>Nom :</label><br>
    <input type="text" name="nom" value="<?= htmlspecialchars($client['nom']) ?>" required><br><br>

    <label>Email :</label><br>
    <input type="email" name="email" value="<?= htmlspecialchars($client['email']) ?>" required><br><br>

    <button type="submit" name="modifier">Modifier</button>
</form>

<p><a href="gestion_clients.php">Retour à la gestion des clients</a></p>

</body>
</html>



