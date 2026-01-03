<?php
session_start();
require '../connexion.php';

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header('Location: connecter.php');
    exit();
}


if (isset($_GET['supprimer'])) {
    $id = intval($_GET['supprimer']);
    $stmt = $pdo->prepare("DELETE FROM paiments WHERE id = ?");
    $stmt->execute([$id]);
    header('Location: gestion_paiments.php?message=Méthode supprimée');
    exit();
}

$liste = $pdo->query("SELECT * FROM paiments ORDER BY id DESC")->fetchAll();
?>

<!DOCTYPE html>
<html>
<head><meta charset="UTF-8"><title>Méthodes de Paiement</title></head>
<body>
<h2>Méthodes de Paiement</h2>
<a href="ajouter_paiment.php">Ajouter une nouvelle méthode</a>
<table border="1" cellpadding="5">
    <tr>
        <th>ID</th><th>Nom</th><th>Description</th><th>Actions</th>
    </tr>
    <?php foreach ($liste as $paiement): ?>
        <tr>
            <td><?= $paiement['id'] ?></td>
            <td><?= htmlspecialchars($paiement['nom']) ?></td>
            <td><?= htmlspecialchars($paiement['description']) ?></td>
            <td>
                <a href="gestion_paiments.php?supprimer=<?= $paiement['id'] ?>"
                   onclick="return confirm('Supprimer cette méthode ?');">Supprimer</a>
            </td>
        </tr>
    <?php endforeach; ?>
</table>
</body>
</html>

