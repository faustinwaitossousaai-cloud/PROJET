<?php
// catalogue.php
require_once 'header.php';

$id = $_GET['id'] ?? 0;

try {
    if ($id) {
        // Afficher un article spécifique
        $sql = "SELECT * FROM articles WHERE id = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$id]);
        $article = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($article):
?>
<div class="product-detail">
    <div>
        <img src="images/<?php echo htmlspecialchars($article['photo']); ?>" 
             alt="<?php echo htmlspecialchars($article['nom']); ?>" 
             class="product-image-large">
    </div>
    <div>
        <h1><?php echo htmlspecialchars($article['nom']); ?></h1>
        <p class="product-price"><?php echo number_format($article['prix'], 0, ',', ' '); ?> FCFA</p>
        
        <div class="product-description">
            <?php echo nl2br(htmlspecialchars($article['description'])); ?>
        </div>
        
        <p><strong>Type:</strong> <?php echo htmlspecialchars($article['type']); ?></p>
        <p><em>Livraison rapide (EX...) paiement sur place : N'Djamena-Tchad.</em></p>
        
        <form method="post" action="panier.php?action=ajouter">
            <input type="hidden" name="id_article" value="<?php echo $article['id']; ?>">
            <div class="form-group">
                <label for="quantite">Quantité:</label>
                <select name="quantite" id="quantite">
                    <?php for ($i = 1; $i <= 12; $i++): ?>
                        <option value="<?php echo $i; ?>"><?php echo $i; ?></option>
                    <?php endfor; ?>
                </select>
            </div>
            <button type="submit" class="btn">Ajouter au panier</button>
        </form>
    </div>
</div>
<?php
        else:
            echo '<div class="message error">Article non trouvé</div>';
        endif;
    } else {
        // Afficher tous les articles horizontalement
        echo '<h2 class="section-title">Tous les articles</h2>';
        
        $sql = "SELECT * FROM articles ORDER BY nom";
        $stmt = $pdo->query($sql);
?>
<!-- Conteneur principal pour les articles -->
<div class="articles-horizontal-container">
    <?php while ($article = $stmt->fetch(PDO::FETCH_ASSOC)): ?>
    <div class="article-card-horizontal">
        <div class="article-image-container">
            <img src="images/<?php echo htmlspecialchars($article['photo']); ?>" 
                 alt="<?php echo htmlspecialchars($article['nom']); ?>" 
                 class="article-image">
        </div>
        <div class="article-info">
            <h3 class="article-name"><?php echo htmlspecialchars($article['nom']); ?></h3>
            <p class="article-type"><strong>Type:</strong> <?php echo htmlspecialchars($article['type']); ?></p>
            <p class="article-price"><?php echo number_format($article['prix'], 0, ',', ' '); ?> FCFA</p>
            <div class="article-actions">
                <a href="catalogue.php?id=<?php echo $article['id']; ?>" class="btn-view">Voir détails</a>
                <form method="post" action="panier.php?action=ajouter" class="add-to-cart-form">
                    <input type="hidden" name="id_article" value="<?php echo $article['id']; ?>">
                    <input type="hidden" name="quantite" value="1">
                    <button type="submit" class="btn-add-cart">
                        <i class="fas fa-cart-plus"></i> Ajouter
                    </button>
                </form>
            </div>
        </div>
    </div>
    <?php endwhile; ?>
</div>
<?php
    }
} catch (PDOException $e) {
    echo '<div class="message error">Erreur : ' . $e->getMessage() . '</div>';
}
?>

<?php require_once 'footer.php';