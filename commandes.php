

<?php
// Toutes les fonctions utilisent $pdo
// Connexion déjà incluse dans index.php

function ajouter($nom, $image, $prix, $desc) {
    global $pdo;
    $req = $pdo->prepare("INSERT INTO produits (nom, image, prix, description) VALUES (?, ?, ?, ?)");
    $req->execute([$nom, $image, $prix, $desc]);
    $req->closeCursor();
}

function afficher() {
    global $pdo;
    $req = $pdo->prepare("SELECT * FROM produits ORDER BY id DESC");
    $req->execute();
    $data = $req->fetchAll(PDO::FETCH_OBJ);
    $req->closeCursor();
    return $data;
}

function supprimer($id) {
    global $pdo;
    $req = $pdo->prepare("DELETE FROM produits WHERE id = ?");
    $req->execute([$id]);
    $req->closeCursor();
}
?>
