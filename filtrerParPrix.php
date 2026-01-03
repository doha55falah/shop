<?php

require('../connexion.php');

$order_by = "prix ASC";
if (isset($_GET['tri'])) {
    if ($_GET['tri'] === 'prix_desc') {
        $order_by = "prix DESC";
    } elseif ($_GET['tri'] === 'prix_asc') {
        $order_by = "prix ASC";
    }
}

// Exécution de la requête
$sql = "SELECT * FROM produits ORDER BY $order_by";
$stmt = $pdo->prepare($sql);
$stmt->execute();
$produits = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!-- HTML pour trier les produits -->
<form method="get" action="filtrerParPrix.php">
    <label for="tri">Trier par prix :</label>
    <select name="tri" onchange="this.form.submit()">
        <option value="">-- Sélectionner --</option>
        <option value="prix_asc" <?= (isset($_GET['tri']) && $_GET['tri'] === 'prix_asc') ? 'selected' : '' ?>>Prix croissant</option>
        <option value="prix_desc" <?= (isset($_GET['tri']) && $_GET['tri'] === 'prix_desc') ? 'selected' : '' ?>>Prix décroissant</option>
    </select>
</form>

<!-- Affichage des produits -->
<table border="1">
    <tr>
        <th>Nom</th>
        <th>Prix</th>
        <th>Description</th>
    </tr>
    <?php foreach ($produits as $produit): ?>
        <tr>
            <td><?= htmlspecialchars($produit['nom']) ?></td>
            <td><?= htmlspecialchars($produit['prix']) ?> €</td>
            <td><?= htmlspecialchars($produit['description']) ?></td>
        </tr>
    <?php endforeach; ?>
</table>


