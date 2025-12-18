<?php
// insertion.php
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        // Récupérer et valider les données
        $nom = htmlspecialchars($_POST['nom']);
        $prenom = htmlspecialchars($_POST['prenom']);
        $adresse = htmlspecialchars($_POST['adresse']);
        $ville = htmlspecialchars($_POST['ville']);
        $email = filter_var($_POST['email'], FILTER_VALIDATE_EMAIL);
        $passwrd = password_hash($_POST['passwrd'], PASSWORD_DEFAULT);
        
        if (!$email) {
            die("Adresse email invalide");
        }
        
        // Vérifier si l'email existe déjà
        $sql_check = "SELECT id FROM clients WHERE email = ?";
        $stmt_check = $pdo->prepare($sql_check);
        $stmt_check->execute([$email]);
        
        if ($stmt_check->fetch()) {
            die("Cet email est déjà utilisé");
        }
        
        // Insérer le nouveau client
        $sql = "INSERT INTO clients (nom, prenom, adresse, ville, email, passwrd) 
                VALUES (?, ?, ?, ?, ?, ?)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$nom, $prenom, $adresse, $ville, $email, $passwrd]);
        
        // Récupérer l'ID du client
        $client_id = $pdo->lastInsertId();
        
        // Connecter automatiquement le client
        $_SESSION['client_id'] = $client_id;
        
        // Message de succès
        echo '<!DOCTYPE html>
        <html lang="fr">
        <head>
            <meta charset="UTF-8">
            <title>Inscription réussie</title>
            <link rel="stylesheet" href="style.css">
        </head>
        <body>
            <div class="container" style="text-align: center; padding: 50px;">
                <div class="message success">
                    <h2>Inscription réussie !</h2>
                    <p>Votre compte a été créé avec succès.</p>
                    <p>Redirection vers la page d\'accueil...</p>
                </div>
            </div>
            <script>
                setTimeout(function() {
                    window.location.href = "index.php";
                }, 3000);
            </script>
        </body>
        </html>';
        
    } catch (PDOException $e) {
        die("Erreur : " . $e->getMessage());
    }
} else {
    header('Location: inscription.php');
}
?>