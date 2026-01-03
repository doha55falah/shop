<?php
session_start();
require '../connexion.php';

if (isset($_GET['supprimer'])) {
    $idASupprimer = $_GET['supprimer'];

  
    $stmt = $pdo->prepare("DELETE FROM clients WHERE id = ?");
    $stmt->execute([$idASupprimer]);
    header('Location: gestion.clients.php');
    exit();
   
   
   
   
}


$stmt = $pdo->query("SELECT * FROM clients ORDER BY id ASC");
$clients = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Gestion des Clients</title>
    <style>
        table {
            border-collapse: collapse;
            width: 80%;
            margin: 20px auto;
        }
        th, td {
            border: 1px solid #999;
            padding: 8px 12px;
            text-align: center;
        }
        th {
            background-color: #eee;
        }
        a.button {
            padding: 5px 10px;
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

<h2 style="text-align:center;">Gestion des Clients</h2>

<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Nom</th>
            <th>Email</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php if ($clients): ?>
            <?php foreach ($clients as $client): ?>
                <tr>
                    <td><?= htmlspecialchars($client['id']) ?></td>
                    <td><?= htmlspecialchars($client['nom']) ?></td>
                    <td><?= htmlspecialchars($client['email']) ?></td>
                    <td>
                        <a class="button" href="modifier_client.php?id=<?= $client['id'] ?>">Modifier</a>
                       
            
                        <a class="button supprimer" href="supprimer_client.php?supprimer=<?= $client['id'] ?>"
                           onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce client ?');">Supprimer</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr><td colspan="4">Aucun client trouvé.</td></tr>
        <?php endif; ?>
    </tbody>
</table>

</body>
</html>
