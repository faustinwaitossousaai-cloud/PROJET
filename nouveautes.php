<?php
require_once 'header.php';

// Récupérer les nouveaux articles (moins d'un mois)
$un_mois_plus_tot = date('Y-m-d', strtotime('-1 month'));

try {
    $sql = "SELECT * FROM articles WHERE date_ajout >= :date_limite ORDER BY date_ajout DESC";
    $stmt = $pdo->prepare($sql);
    $stmt->execute(['date_limite' => $un_mois_plus_tot]);
    $articles = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $error = "Erreur lors de la récupération des nouveautés : " . $e->getMessage();
}
?>

<div class="products-section">
    <h2 class="section-title">Nouveautés</h2>
    
    <?php if (isset($error)): ?>
        <div class="message error"><?php echo $error; ?></div>
    <?php elseif (empty($articles)): ?>
        <div class="message info">Aucune nouveauté pour le moment.</div>
    <?php else: ?>
        <div class="products-grid">
            <?php foreach ($articles as $article): ?>
                <div class="product-card">
                    <a href="catalogue.php?id=<?php echo $article['id']; ?>" class="new-badge">
                        <img src="images/<?php echo htmlspecialchars($article['photo']); ?>" 
                             alt="<?php echo htmlspecialchars($article['nom']); ?>" 
                             class="product-image">
                    </a>
                    <div class="product-info">
                        <h3 class="product-name"><?php echo htmlspecialchars($article['nom']); ?></h3>
                        <p class="product-price"><?php echo number_format($article['prix'], 0, ',', ' '); ?> FCFA</p>
                        <a href="catalogue.php?id=<?php echo $article['id']; ?>" class="btn">Voir le produit</a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<?php require_once 'footer.php'; ?>
