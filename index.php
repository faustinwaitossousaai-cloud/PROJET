<?php
// index.php
require_once 'header.php';
?>

<div class="products-section">
    <h2 class="section-title">Articles en vedette</h2>
    
    <div class="products-grid">
        <?php
        try {
            // Récupérer tous les articles
            $sql = "SELECT * FROM articles ORDER BY RAND() LIMIT 6";
            $stmt = $pdo->query($sql);
            
            while ($article = $stmt->fetch(PDO::FETCH_ASSOC)):
        ?>
        <div class="product-card">
            <a href="catalogue.php?id=<?php echo $article['id']; ?>">
                <img src="images/<?php echo htmlspecialchars($article['photo']); ?>" 
                     alt="<?php echo htmlspecialchars($article['nom']); ?>" 
                     class="product-image">
            </a>
            <div class="product-info">
                <h3 class="product-name"><?php echo htmlspecialchars($article['nom']); ?></h3>
                <p class="product-price"><?php echo number_format($article['prix'], 0, ',', ' '); ?> FCFA</p>
                <a href="catalogue.php?id=<?php echo $article['id']; ?>" class="btn">Voir détails</a>
            </div>
        </div>
        <?php
            endwhile;
        } catch (PDOException $e) {
            echo '<div class="message error">Erreur : ' . $e->getMessage() . '</div>';
        }
        ?>
    </div>
    
    <div style="text-align: center; margin-top: 30px;">
        <a href="catalogue.php" class="btn">Voir tout le catalogue</a>
    </div>
</div>

<?php require_once 'footer.php'; ?>