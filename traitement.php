<?php
// traitement.php
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'];
    $passwrd = $_POST['passwrd'];
    
    try {
        // Rechercher le client par email
        $sql = "SELECT * FROM clients WHERE email = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$email]);
        $client = $stmt->fetch(PDO::FETCH_ASSOC);
        
        // Vérifier le mot de passe
        if ($client && password_verify($passwrd, $client['passwrd'])) {
            // Connexion réussie
            $_SESSION['client_id'] = $client['id'];
            $_SESSION['client_nom'] = $client['nom'];
            $_SESSION['client_prenom'] = $client['prenom'];
            
            // Redirection vers la page commandes
            header('Location: commandes.php');
            exit;
        } else {
            // Échec de connexion
            echo '<!DOCTYPE html>
            <html lang="fr">
            <head>
                <meta charset="UTF-8">
                <title>Échec de connexion</title>
                <link rel="stylesheet" href="style.css">
            </head>
            <body>
                <div class="container" style="text-align: center; padding: 50px;">
                    <div class="message error">
                        <h2>Échec de connexion</h2>
                        <p>Email ou mot de passe incorrect.</p>
                        <p>Redirection vers la page de connexion...</p>
                    </div>
                </div>
                <script>
                    setTimeout(function() {
                        window.location.href = "connexion.php";
                    }, 3000);
                </script>
            </body>
            </html>';
        }
    } catch (PDOException $e) {
        die("Erreur : " . $e->getMessage());
    }
} else {
    header('Location: connexion.php');
}
?>