<?php
session_start();
require '../connexion.php';


if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header('Location: connecter.php');
    exit();
}


if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['nom'])) {
    $nom = trim($_POST['nom']);
    $description = trim($_POST['description']);

    if (!empty($nom)) {
        $stmt = $pdo->prepare("INSERT INTO paiments (nom, description) VALUES (?, ?)");
        $stmt->execute([$nom, $description]);

        header('Location: gestion_paiments.php?message=Méthode+ajoutée');
        exit();
    } else {
        $erreur = "Le nom est requis.";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Ajouter une Méthode de Paiement</title>
</head>
<body>
    <h2>Ajouter une Méthode de Paiement</h2>

    <?php if (isset($erreur)) echo "<p style='color:red;'>$erreur</p>"; ?>

    <form method="POST" action="">
        <label>Nom de la méthode :</label><br>
        <input type="text" name="nom" required><br><br>

        <label>Description :</label><br>
        <textarea name="description"></textarea><br><br>

        <button type="submit">Ajouter</button>
    </form>
</body>
</html>
