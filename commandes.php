<?php
// Démarrer la session et inclure la configuration en premier
session_start();
ob_start();
require_once 'config.php';

// Vérifier si l'utilisateur est connecté
if (!estConnecte()) {
    header('Location: connexion.php?redirect=commandes.php');
    exit;
}

// Inclure le header après les redirections
require_once 'header.php';

$client_id = getClientId();

try {
    // Récupérer les commandes du client
    $sql = "SELECT c.*, 
                   (SELECT SUM(lc.total) 
                    FROM ligne_commandes lc 
                    WHERE lc.id_commande = c.id) as total_commande
            FROM commandes c 
            WHERE c.id_client = ? 
            ORDER BY c.date_commande DESC";
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$client_id]);
    $commandes = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<h2 class="section-title">Mes Commandes</h2>

<?php if (empty($commandes)): ?>
    <div class="message">
        <p>Vous n'avez pas encore passé de commande.</p>
        <a href="catalogue.php" class="btn">Voir le catalogue</a>
    </div>
<?php else: ?>
    <?php foreach ($commandes as $commande): ?>
    <div class="table-container" style="margin-bottom: 30px;">
        <h3>Commande #<?php echo $commande['id']; ?> - 
            <?php echo date('d/m/Y', strtotime($commande['date_commande'])); ?></h3>
        
        <?php
        // Récupérer les articles de cette commande
        $sql_articles = "SELECT lc.*, a.nom, a.photo, a.prix 
                         FROM ligne_commandes lc 
                         JOIN articles a ON lc.id_article = a.id 
                         WHERE lc.id_commande = ?";
        $stmt_articles = $pdo->prepare($sql_articles);
        $stmt_articles->execute([$commande['id']]);
        $articles = $stmt_articles->fetchAll(PDO::FETCH_ASSOC);
        ?>
        
        <table>
            <thead>
                <tr>
                    <th>Article</th>
                    <th>Prix unitaire</th>
                    <th>Quantité</th>
                    <th>Total</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($articles as $article): ?>
                <tr>
                    <td>
                        <img src="images/<?php echo htmlspecialchars($article['photo']); ?>" 
                             alt="<?php echo htmlspecialchars($article['nom']); ?>" 
                             style="width: 50px; height: 50px; object-fit: cover; margin-right: 10px;">
                        <?php echo htmlspecialchars($article['nom']); ?>
                    </td>
                    <td><?php echo number_format($article['prix'], 0, ',', ' '); ?> FCFA</td>
                    <td><?php echo $article['quantité']; ?></td>
                    <td><?php echo number_format($article['total'], 0, ',', ' '); ?> FCFA</td>
                </tr>
                <?php endforeach; ?>
            </tbody>
            <tfoot>
                <tr>
                    <td colspan="3" style="text-align: right;"><strong>Total de la commande :</strong></td>
                    <td><strong><?php echo number_format($commande['total_commande'], 0, ',', ' '); ?> FCFA</strong></td>
                </tr>
            </tfoot>
        </table>
        
        <div style="text-align: right; margin-top: 10px;">
            <button onclick="window.print()" class="btn">Imprimer le bon de commande</button>
        </div>
    </div>
    <?php endforeach; ?>
<?php endif; ?>

<?php
} catch (PDOException $e) {
    echo '<div class="message error">Erreur : ' . $e->getMessage() . '</div>';
}

require_once 'footer.php';
?>