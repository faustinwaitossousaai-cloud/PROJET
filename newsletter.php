<?php
// newsletter.php
session_start();
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
    $consent = isset($_POST['consent']) ? true : false;
    
    if (filter_var($email, FILTER_VALIDATE_EMAIL) && $consent) {
        // Enregistrer dans la base de données
        try {
            $stmt = $pdo->prepare("INSERT INTO newsletter (email, date_inscription) VALUES (?, NOW())");
            $stmt->execute([$email]);
            
            $_SESSION['success'] = "Merci pour votre inscription à notre newsletter!";
        } catch (PDOException $e) {
            $_SESSION['error'] = "Vous êtes déjà inscrit à notre newsletter.";
        }
    } else {
        $_SESSION['error'] = "Veuillez fournir une adresse email valide et accepter les conditions.";
    }
    
    header('Location: ' . $_SERVER['HTTP_REFERER']);
    exit;
}
?>