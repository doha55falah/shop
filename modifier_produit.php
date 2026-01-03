<?php
session_start();
require '../connexion.php';


if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header('Location: connecter.php');
    exit();
}


if (!isset($_GET['id'])) {
    echo "ID du produit non spécifié.";
    exit();
}

$id = intval($_GET['id']);


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = $_POST['nom'] ?? '';
    $prix = $_POST['prix'] ?? '';
    $description = $_POST['description'] ?? '';
    $categorie = $_POST['cotegorie'] ?? '';

    
    $stmt = $pdo->prepare("UPDATE produits SET nom = ?, prix = ?, description = ?,categorie = ? WHERE id = ?");
    $stmt->execute([$nom, $prix, $description,$categorie, $id]);

    header("Location: gestion_produits.php?message=Produit+modifié+avec+succès");
    exit();
}


$stmt = $pdo->prepare("SELECT * FROM produits WHERE id = ?");
$stmt->execute([$id]);
$produit = $stmt->fetch();

if (!$produit) {
    echo "Produit introuvable.";
    exit();
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modifier Produit</title>
    <style>
        form {
            width: 400px;
            margin: 30px auto;
            padding: 20px;
            border: 1px solid #ccc;
            border-radius: 8px;
        }
        input, textarea {
            width: 100%;
            margin: 8px 0;
            padding: 8px;
        }
        button {
            padding: 10px;
            background-color: #4CAF50;
            color: white;
            border: none;
            border-radius: 4px;
        }
    </style>
</head>
<body>

<h2 style="text-align:center;">Modifier le Produit</h2>

<form method="POST">
    <label>Nom :</label>
    <input type="text" name="nom" value="<?= htmlspecialchars($produit['nom']) ?>" required>

    <label>Prix :</label>
    <input type="number" step="0.01" name="prix" value="<?= htmlspecialchars($produit['prix']) ?>" required>

    <label>Description :</label>
    <textarea name="description" rows="5"><?= htmlspecialchars($produit['description']) ?></textarea>

    <label>Categorie:</label>
    <input type="text" name="categorie" value="<?= htmlspecialchars($produit['categorie']) ?>" required>

    <button type="submit">Enregistrer</button>
</form>

</body>
</html>
