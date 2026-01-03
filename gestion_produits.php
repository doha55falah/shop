<?php
session_start();
require '../connexion.php';

// Vérifier si l'utilisateur est un admin
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header('Location: connecter.php');
    exit();
}

// Récupérer tous les produits
$stmt = $pdo->query("SELECT * FROM produits ORDER BY id ASC");
$produits = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Gestion des Produits</title>
    <style>
        table {
            border-collapse: collapse;
            width: 90%;
            margin: 20px auto;
        }
        th, td {
            border: 1px solid #999;
            padding: 10px;
            text-align: center;
        }
        th {
            background-color: #f2f2f2;
        }
        a.button {
            padding: 6px 12px;
            background-color: #4CAF50;
            color: white;
            text-decoration: none;
            border-radius: 4px;
        }
        a.button.supprimer {
            background-color: #f44336;
        }
    </style>
</head>
<body>

<h2 style="text-align:center;">Gestion des Produits</h2>

<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Nom</th>
            <th>Prix</th>
            <th>Description</th>
            <th>categorie</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php if ($produits): ?>
            <?php foreach ($produits as $produit): ?>
                <tr>
                    <td><?= htmlspecialchars($produit['id']) ?></td>
                    <td><?= htmlspecialchars($produit['nom']) ?></td>
                    <td><?= htmlspecialchars($produit['prix']) ?> €</td>
                    <td><?= htmlspecialchars($produit['description']) ?></td>
                    <td><?= htmlspecialchars($produit['categorie']) ?></td>
                    <td>
                        <a class="button" href="modifier_produit.php?id=<?= $produit['id'] ?>">Modifier</a>
                        <a class="button supprimer" href="supprimer_produit.php?supprimer=<?= $produit['id'] ?>" 
                           onclick="return confirm('Voulez-vous vraiment supprimer ce produit ?');">Supprimer</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr><td colspan="5">Aucun produit trouvé.</td></tr>
        <?php endif; ?>
    </tbody>
</table>

</body>
</html>
