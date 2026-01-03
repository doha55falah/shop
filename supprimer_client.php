<?php
session_start();
require '../connexion.php';

// Vérifier que l'utilisateur est admin
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header("Location: connecter.php");
    exit();
}

// Vérifier que l'ID est passé par POST
if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['supprimer'])) {
  $id = intval($_GET['supprimer']);
    // Vérifier si le client existe
    $stmt = $pdo->prepare("SELECT * FROM clients WHERE id = ?");
    $stmt->execute([$id]);
    $client = $stmt->fetch();

    if (!$client) {
        header("Location: gestion_clients.php?message=Client+introuvable");
        exit();
    }

    // Supprimer le client
    $stmt = $pdo->prepare("DELETE FROM clients WHERE id = ?");
    $stmt->execute([$id]);

    // Rediriger avec message
    header("Location: gestion_clients.php?message=Client+supprimé+avec+succès");
    exit();
} else {
    header("Location: gestion_clients.php?message=Requête+invalide");
    exit();
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Gestion des Clients</title></head>
    <body>
<form method="POST" action="supprimer_client.php" style="display:inline;">
    <input type="hidden" name="id" value="<?= $client['id'] ?>">
    <button type="submit" class="supprimer"
            onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce client ?');">
        Supprimer
    </button>
</form>
</body>
</html>