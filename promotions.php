<?php
require_once 'header.php';

// Vérifier si la colonne promotion existe
$columnExists = false;
try {
    $check = $pdo->query("SHOW COLUMNS FROM articles LIKE 'promotion'");
    $columnExists = ($check->rowCount() > 0);
} catch (PDOException $e) {
    // La table ou la colonne n'existe pas encore
}

// Récupérer les articles en promotion
$articles = [];
$error = '';

if ($columnExists) {
    try {
        $sql = "SELECT * FROM articles WHERE promotion > 0 ORDER BY promotion DESC";
        $stmt = $pdo->query($sql);
        $articles = $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        $error = "Erreur lors de la récupération des promotions : " . $e->getMessage();
    }
} else {
    $error = "La fonctionnalité des promotions n'est pas encore configurée. <a href='update_database.php'>Cliquez ici pour l'activer</a>.";
}
?>

<div class="products-section">
    <h2 class="section-title">Promotions en cours</h2>
    
    <?php if (!empty($error)): ?>
        <div class="message error"><?php echo $error; ?></div>
    <?php elseif (empty($articles)): ?>
        <div class="message info">
            Aucune promotion en cours pour le moment.
            <?php if (estConnecte() && $_SESSION['is_admin'] ?? false): ?>
                <br><a href="update_database.php">Ajouter des exemples de promotions</a>
            <?php endif; ?>
        </div>
    <?php else: ?>
        <div class="products-grid">
            <?php foreach ($articles as $article): ?>
                <div class="product-card">
                    <a href="catalogue.php?id=<?php echo $article['id']; ?>">
                        <img src="images/<?php echo htmlspecialchars($article['photo']); ?>" 
                             alt="<?php echo htmlspecialchars($article['nom']); ?>" 
                             class="product-image">
                        <div class="promo-badge">
                            -<?php echo $article['promotion']; ?>%
                        </div>
                    </a>
                    <div class="product-info">
                        <h3 class="product-name"><?php echo htmlspecialchars($article['nom']); ?></h3>
                        <div class="price-container">
                            <span class="old-price"><?php echo number_format($article['prix'], 0, ',', ' '); ?> FCFA</span>
                            <span class="product-price">
                                <?php 
                                $nouveau_prix = $article['prix'] * (1 - $article['promotion'] / 100);
                                echo number_format($nouveau_prix, 0, ',', ' '); 
                                ?> FCFA
                            </span>
                        </div>
                        <a href="catalogue.php?id=<?php echo $article['id']; ?>" class="btn">Voir l'offre</a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<?php require_once 'footer.php'; ?>
