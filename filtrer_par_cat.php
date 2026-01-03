<?php
require '../connexion.php'; 


$categorie = isset($_GET['categorie']) ? $_GET['categorie'] : '';

if (!empty($categorie)) {
    $stmt = $pdo->prepare("SELECT * FROM produits WHERE categorie = :categorie");
    $stmt->bindParam(':categorie', $categorie);
} else {
    $stmt = $pdo->prepare("SELECT * FROM produits");
}
$stmt->execute();
$produits = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Filtrer les produits par catégorie</title>
</head>
<body>

<h2>Filtrer les produits</h2>

<form method="GET" action="">
    <label for="categorie">Catégorie :</label>
    <select name="categorie" id="categorie">
        <option value="">-- Toutes les catégories --</option>
        <option value="hermes bag" <?= ($categorie == "hermes bag") ? "selected" : "" ?>>hermes bag</option>
        <option value="bag" <?= ($categorie == "bag") ? "selected" : "" ?>>bag</option>
        <option value="sac" <?= ($categorie == "sac") ? "selected" : "" ?>>sac</option>
    
    </select>
    <input type="submit" value="Filtrer">
</form>

<h3>Résultat :</h3>
<?php if (count($produits) > 0): ?>
    <ul>
    <?php foreach ($produits as $produit): ?>
        <li>
            <strong><?= htmlspecialchars($produit['nom']) ?></strong><br>
            Catégorie : <?= htmlspecialchars($produit['categorie']) ?><br>
            Prix : <?= htmlspecialchars($produit['prix']) ?> €
        </li>
    <?php endforeach; ?>
    </ul>
<?php else: ?>
    <p>Aucun produit trouvé.</p>
<?php endif; ?>

</body>
</html>
