
<?php
require_once __DIR__ . '/connexion.php'; // Toujours en premier
require_once __DIR__ . '/commandes.php';
$produits = afficher(); // Maintenant $pdo est défini
?>
<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>MonoShop</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<header>
    <div class="navbar navbar-dark bg-dark shadow-sm">
        <div class="container">
            <a href="#" class="navbar-brand"><strong>MonoShop</strong></a>
        </div>
    </div>
</header>

<main>
    <div class="album py-5 bg-light">
        <div class="container">
            <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 g-3">
                <?php foreach($produits as $produit): ?> 
                <div class="col">
                    <div class="card shadow-sm">
                        <h3><?= htmlspecialchars($produit->nom) ?></h3>
                        <img src="<?= htmlspecialchars($produit->image) ?>" style="width: 24%">
                        <div class="card-body">
                            <p class="card-text"><?= htmlspecialchars(substr($produit->description, 0, 160)) ?>...</p>
                            <div class="d-flex justify-content-between align-items-center">
                                <div class="btn-group">
                                    <a href="produit.php?pdt=<?= $produit->id ?>"><button type="button" class="btn btn-sm btn-success">Voir plus</button></a>
                                </div>
                                <small class="text" style="font-weight: bold;"><?= htmlspecialchars($produit->prix) ?> €</small>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</main>

</body>
</html>
