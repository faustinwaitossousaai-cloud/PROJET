<?php
require_once 'header.php';

try {
    $sql = "SELECT * FROM articles ORDER BY RAND() LIMIT 12";
    $stmt = $pdo->query($sql);
    $articles = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="page-container">
    <div class="content-wrapper">
        <h1><i class="fas fa-bolt"></i> Ventes Flash</h1>
        <p class="page-description">Profitez de nos ventes flash avec des réductions exceptionnelles pour une durée limitée !</p>

        <?php if (empty($articles)): ?>
            <div class="message info">Aucune vente flash disponible pour le moment.</div>
        <?php else: ?>
            <div class="products-grid">
                <?php foreach ($articles as $article): ?>
                <div class="product-card">
                    <a href="catalogue.php?id=<?php echo $article['id']; ?>">
                        <img src="images/<?php echo htmlspecialchars($article['photo']); ?>" 
                             alt="<?php echo htmlspecialchars($article['nom']); ?>" 
                             class="product-image">
                        <div class="product-info">
                            <h3 class="product-name"><?php echo htmlspecialchars($article['nom']); ?></h3>
                            <p class="product-price"><?php echo number_format($article['prix'], 0, ',', ' '); ?> FCFA</p>
                            <span class="btn">Voir détails</span>
                        </div>
                    </a>
                </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php
} catch (PDOException $e) {
    echo '<div class="message error">Erreur : ' . $e->getMessage() . '</div>';
}

require_once 'footer.php';
?>
