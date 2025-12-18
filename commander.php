<?php
// commander.php
require_once 'config.php';

if (!estConnecte()) {
    header('Location: connexion.php');
    exit;
}

if (empty($_SESSION['panier'])) {
    header('Location: panier.php');
    exit;
}

$client_id = getClientId();

try {
    // Commencer une transaction
    $pdo->beginTransaction();
    
    // 1. Créer la commande
    $sql_commande = "INSERT INTO commandes (id_client, date_commande) VALUES (?, CURDATE())";
    $stmt_commande = $pdo->prepare($sql_commande);
    $stmt_commande->execute([$client_id]);
    $id_commande = $pdo->lastInsertId();
    
    // 2. Ajouter les articles de la commande
    $total_commande = 0;
    
    foreach ($_SESSION['panier'] as $item) {
        // Récupérer le prix de l'article
        $sql_article = "SELECT prix FROM articles WHERE id = ?";
        $stmt_article = $pdo->prepare($sql_article);
        $stmt_article->execute([$item['id_article']]);
        $article = $stmt_article->fetch(PDO::FETCH_ASSOC);
        
        $total = $article['prix'] * $item['quantite'];
        $total_commande += $total;
        
        // Insérer la ligne de commande
        $sql_ligne = "INSERT INTO ligne_commandes (id_commande, id_article, quantité, total) 
                      VALUES (?, ?, ?, ?)";
        $stmt_ligne = $pdo->prepare($sql_ligne);
        $stmt_ligne->execute([$id_commande, $item['id_article'], $item['quantite'], $total]);
    }
    
    // Valider la transaction
    $pdo->commit();
    
    // Vider le panier
    $_SESSION['panier'] = [];
    
    // Rediriger vers la page de commande avec succès
    $_SESSION['commande_success'] = $id_commande;
    header('Location: commandes.php');
    exit;
    
} catch (PDOException $e) {
    // Annuler la transaction en cas d'erreur
    $pdo->rollBack();
    die("Erreur lors de la commande : " . $e->getMessage());
}
?>