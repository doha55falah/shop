


<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion Administrateur</title>
    <link rel="stylesheet" href="styles.css"> 
</head>
<body>
    <div class="login-container">
        <h2>Connexion Administrateur</h2>
        <?php if (isset($erreur)) { echo "<p class='error'>$erreur</p>"; } ?>
        <form action="session.php" method="POST">
            <div class="input-group">
                <label for="email">Email :</label>
                <input type="email" name="email" id="email" required>
            </div>
            <div class="input-group">
                <label for="password">Mot de passe :</label>
                <input type="password" name="password" id="password" required>
           
                </div>
            <input type="submit" name="Se_connecter" value="Se connecter" >
        </form>
     
    </div>
</body>
</html>
<?php



require "connexion.php"; // Inclure le fichier de connexion à la base de données
session_start(); // Démarrer la session

// Vérifier si le formulaire a été soumis
if(isset($_POST['Se_connecter'])) {
    echo "Formulaire soumis<br>"; // Debug

    // Récupérer les données du formulaire de manière sécurisée
    $email = htmlspecialchars($_POST['email']);
    $password = htmlspecialchars($_POST['password']);
      
        
        if (!empty($mot_de_passe)) {
            // Hachage sécurisé du mot de passe
            $hash = password_hash($mot_de_passe, PASSWORD_DEFAULT);
            echo "Mot de passe haché : <br><strong>$hash</strong>";
        }}
 
    echo "Email reçu : $email<br>"; // Debug
    echo "Mot de passe reçu : $password<br>"; // Debug
   
    // Vérifier si l'email existe dans la base de données
    $req = $pdo->prepare("SELECT * FROM admin WHERE email = ?");
    $req->execute([$email]);
    $admin = $req->fetch();
    var_dump($admin); // Debug : afficher les informations de l'utilisateur

    if($admin) {
        // Vérifier si le mot de passe est correct
        if(password_verify($password, $admin['password'])) {
            // Authentification réussie
            $_SESSION['admin'] = $admin['id'];
            echo "Connexion réussie<br>"; // Debug
            header("Location: /monoshop/admin/ajouter.php");
            exit();
        } else {
            // Mot de passe incorrect
            echo "Mot de passe incorrect.";
        }
    } else {
        // Utilisateur non trouvé
        echo "Aucun compte trouvé avec cet email.";
    }
 else {
    echo "Formulaire non soumis";
}
?>


