


<?php
// Afficher les erreurs pour diagnostic
session_start();


require('../connexion.php');  // inclure la connexion à la BDD

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Récupérer et nettoyer les données du formulaire
    $email = filter_var($_POST['email'] ?? '', FILTER_VALIDATE_EMAIL);
    $password = $_POST['password'] ?? '';
    
// Juste pour tester directement
$plain_password = "monoshop123"; // le mot de passe en clair que tu testes
$hashed_password = '$2y$10$.ZyZr1vEkWU4Phqn.CqcJulwGyPtzYT28B97luHfnV8Jcgs4fbvIy'; // ton hash dans la base


if (password_verify($plain_password, $hashed_password)) {
    echo "Le mot de passe est correct.";
} else {
    echo "Mot de passe incorrect.";
}


    if (!$email || empty($password)) {
        echo "Veuillez entrer un email valide et un mot de passe.";
        exit;
    }

    // Préparer la requête pour récupérer l'admin par email
    $query = "SELECT * FROM admin  WHERE email = :email LIMIT 1";
    $stmt = $pdo->prepare($query);
    $stmt->execute(['email' => $email]);
    $admin = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($admin) {
        // Vérifier le mot de passe avec password_verify
        if ($admin && password_verify($password, $admin['password'])) {
            $_SESSION['user'] = [
                'id' => $admin['id'],
                'email' => $admin['email'],
                'role' => $admin['role'] // ← Très important
            ];
            header("Location: gestion_produits.php"); // Rediriger vers la page de connexion
            exit();
            // Ici, tu peux démarrer une session, rediriger, etc.
        } else {
            echo "Mot de passe incorrect.";
        }
    } else {
        echo "Admin non trouvé avec cet email.";
    }
} else {
    echo "Méthode HTTP non autorisée.";
}


?>

<!DOCTYPE html>
<html>
<head>
    <title>Connexion Administrateur</title>
</head>
<body>
    <h2>Connexion Administrateur</h2>
    <form method="POST" action="">
        <label>Email :</label><br>
        <input type="email" name="email" required><br>

        <label>Mot de passe :</label><br>
        <input type="password" name="password" required><br>

        <button type="submit" name="se_connecter">Se connecter</button>
    </form>
</body>
</html>
