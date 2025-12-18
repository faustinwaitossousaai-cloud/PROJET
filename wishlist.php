<?php
session_start();
ob_start();
require_once 'config.php';

if (!estConnecte()) {
    header('Location: connexion.php?redirect=wishlist.php');
    exit;
}

require_once 'header.php';
?>

<div class="page-container">
    <div class="content-wrapper">
        <h1><i class="fas fa-heart"></i> Ma Liste de Souhaits</h1>
        
        <div class="account-section">
            <p>Bienvenue dans votre espace Ma Liste de Souhaits.</p>
            <p>Cette fonctionnalité est en cours de développement.</p>
            <a href="index.php" class="btn">Retour à l'accueil</a>
        </div>
    </div>
</div>

<style>
.page-container {
    max-width: 1200px;
    margin: 40px auto;
    padding: 0 15px;
}

.content-wrapper {
    background: #fff;
    border-radius: 8px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    padding: 30px;
}

.content-wrapper h1 {
    color: #232f3e;
    margin-bottom: 20px;
    display: flex;
    align-items: center;
    gap: 10px;
}

.account-section {
    text-align: center;
    padding: 40px 20px;
}

.account-section p {
    font-size: 1.1rem;
    color: #555;
    margin-bottom: 15px;
}
</style>

<?php require_once 'footer.php'; ?>
