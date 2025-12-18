<?php
session_start();
ob_start();
require_once 'config.php';

if (!estConnecte()) {
    header('Location: connexion.php');
    exit;
}

if (!isset($_SESSION['commande_id'])) {
    header('Location: index.php');
    exit;
}

require_once 'header.php';

$commande_id = $_SESSION['commande_id'];
$client_id = getClientId();

try {
    // Récupérer les détails de la commande
    $sql = "SELECT c.*, 
                   (SELECT SUM(lc.total) FROM ligne_commandes lc WHERE lc.id_commande = c.id) as total_commande
            FROM commandes c 
            WHERE c.id = ? AND c.id_client = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$commande_id, $client_id]);
    $commande = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$commande) {
        header('Location: index.php');
        exit;
    }
    
    // Récupérer les articles de la commande
    $sql = "SELECT lc.*, a.nom, a.photo 
            FROM ligne_commandes lc 
            JOIN articles a ON lc.id_article = a.id 
            WHERE lc.id_commande = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$commande_id]);
    $articles = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Supprimer l'ID de commande de la session
    unset($_SESSION['commande_id']);
    
} catch (PDOException $e) {
    die("Erreur : " . $e->getMessage());
}
?>

<div class="confirmation-container">
    <div class="confirmation-wrapper">
        <div class="success-icon">
            <i class="fas fa-check-circle"></i>
        </div>
        
        <h1>Commande confirmée !</h1>
        <p class="confirmation-message">
            Merci pour votre commande. Votre commande #<?php echo $commande['id']; ?> a été enregistrée avec succès.
        </p>
        
        <div class="order-details">
            <div class="order-header">
                <h2>Détails de la commande</h2>
                <span class="order-number">Commande #<?php echo $commande['id']; ?></span>
            </div>
            
            <div class="order-info-grid">
                <div class="info-item">
                    <i class="fas fa-calendar"></i>
                    <div>
                        <strong>Date de commande</strong>
                        <p><?php echo date('d/m/Y à H:i', strtotime($commande['date_commande'])); ?></p>
                    </div>
                </div>
                
                <div class="info-item">
                    <i class="fas fa-credit-card"></i>
                    <div>
                        <strong>Mode de paiement</strong>
                        <p><?php echo ucfirst(str_replace('_', ' ', $commande['mode_paiement'])); ?></p>
                    </div>
                </div>
                
                <div class="info-item">
                    <i class="fas fa-map-marker-alt"></i>
                    <div>
                        <strong>Adresse de livraison</strong>
                        <p><?php echo htmlspecialchars($commande['adresse_livraison']); ?></p>
                    </div>
                </div>
                
                <div class="info-item">
                    <i class="fas fa-phone"></i>
                    <div>
                        <strong>Téléphone</strong>
                        <p><?php echo htmlspecialchars($commande['telephone']); ?></p>
                    </div>
                </div>
            </div>
            
            <div class="order-items">
                <h3>Articles commandés</h3>
                <table class="items-table">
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
                                <div class="article-cell">
                                    <img src="images/<?php echo htmlspecialchars($article['photo']); ?>" 
                                         alt="<?php echo htmlspecialchars($article['nom']); ?>">
                                    <span><?php echo htmlspecialchars($article['nom']); ?></span>
                                </div>
                            </td>
                            <td><?php echo number_format($article['prix_unitaire'], 0, ',', ' '); ?> FCFA</td>
                            <td><?php echo $article['quantité']; ?></td>
                            <td class="total-cell"><?php echo number_format($article['total'], 0, ',', ' '); ?> FCFA</td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                    <tfoot>
                        <tr>
                            <td colspan="3"><strong>Total de la commande</strong></td>
                            <td class="total-cell"><strong><?php echo number_format($commande['total_commande'], 0, ',', ' '); ?> FCFA</strong></td>
                        </tr>
                    </tfoot>
                </table>
            </div>
            
            <div class="next-steps">
                <h3>Prochaines étapes</h3>
                <div class="steps-grid">
                    <div class="step">
                        <div class="step-icon">
                            <i class="fas fa-envelope"></i>
                        </div>
                        <div class="step-content">
                            <h4>Confirmation par email</h4>
                            <p>Vous recevrez un email de confirmation avec tous les détails de votre commande.</p>
                        </div>
                    </div>
                    
                    <div class="step">
                        <div class="step-icon">
                            <i class="fas fa-box"></i>
                        </div>
                        <div class="step-content">
                            <h4>Préparation</h4>
                            <p>Votre commande sera préparée dans les 24 heures.</p>
                        </div>
                    </div>
                    
                    <div class="step">
                        <div class="step-icon">
                            <i class="fas fa-truck"></i>
                        </div>
                        <div class="step-content">
                            <h4>Livraison</h4>
                            <p>Vous serez contacté pour organiser la livraison.</p>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="action-buttons">
                <a href="commandes.php" class="btn btn-primary">
                    <i class="fas fa-list"></i> Voir mes commandes
                </a>
                <a href="index.php" class="btn btn-secondary">
                    <i class="fas fa-home"></i> Retour à l'accueil
                </a>
                <button onclick="window.print()" class="btn btn-outline">
                    <i class="fas fa-print"></i> Imprimer
                </button>
            </div>
        </div>
    </div>
</div>

<style>
.confirmation-container {
    max-width: 900px;
    margin: 40px auto;
    padding: 0 15px;
}

.confirmation-wrapper {
    background: #fff;
    border-radius: 8px;
    padding: 40px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    text-align: center;
}

.success-icon {
    font-size: 80px;
    color: #27ae60;
    margin-bottom: 20px;
    animation: scaleIn 0.5s ease-out;
}

@keyframes scaleIn {
    from {
        transform: scale(0);
        opacity: 0;
    }
    to {
        transform: scale(1);
        opacity: 1;
    }
}

.confirmation-wrapper h1 {
    color: #232f3e;
    margin-bottom: 15px;
    font-size: 2rem;
}

.confirmation-message {
    color: #555;
    font-size: 1.1rem;
    margin-bottom: 40px;
}

.order-details {
    text-align: left;
    border-top: 2px solid #e7e7e7;
    padding-top: 30px;
}

.order-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 25px;
}

.order-header h2 {
    color: #232f3e;
    margin: 0;
}

.order-number {
    background: #ff9900;
    color: white;
    padding: 8px 15px;
    border-radius: 4px;
    font-weight: 600;
}

.order-info-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 20px;
    margin-bottom: 30px;
}

.info-item {
    display: flex;
    gap: 15px;
    padding: 15px;
    background: #f9f9f9;
    border-radius: 8px;
}

.info-item i {
    font-size: 24px;
    color: #ff9900;
}

.info-item strong {
    display: block;
    color: #232f3e;
    margin-bottom: 5px;
}

.info-item p {
    margin: 0;
    color: #666;
    font-size: 0.95rem;
}

.order-items {
    margin-bottom: 30px;
}

.order-items h3 {
    color: #232f3e;
    margin-bottom: 15px;
}

.items-table {
    width: 100%;
    border-collapse: collapse;
}

.items-table th,
.items-table td {
    padding: 12px;
    text-align: left;
    border-bottom: 1px solid #e7e7e7;
}

.items-table th {
    background: #f5f5f5;
    font-weight: 600;
    color: #232f3e;
}

.article-cell {
    display: flex;
    align-items: center;
    gap: 10px;
}

.article-cell img {
    width: 50px;
    height: 50px;
    object-fit: contain;
    border-radius: 4px;
}

.total-cell {
    color: #ff9900;
    font-weight: 600;
}

.items-table tfoot td {
    padding-top: 15px;
    border-top: 2px solid #232f3e;
    font-size: 1.1rem;
}

.next-steps {
    margin-bottom: 30px;
}

.next-steps h3 {
    color: #232f3e;
    margin-bottom: 20px;
}

.steps-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 20px;
}

.step {
    text-align: center;
    padding: 20px;
    background: #f9f9f9;
    border-radius: 8px;
}

.step-icon {
    font-size: 40px;
    color: #ff9900;
    margin-bottom: 15px;
}

.step-content h4 {
    color: #232f3e;
    margin: 0 0 10px;
}

.step-content p {
    margin: 0;
    color: #666;
    font-size: 0.9rem;
}

.action-buttons {
    display: flex;
    gap: 15px;
    justify-content: center;
    flex-wrap: wrap;
}

.btn {
    padding: 12px 24px;
    border-radius: 4px;
    text-decoration: none;
    font-weight: 500;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    transition: all 0.3s;
    border: none;
    cursor: pointer;
    font-size: 1rem;
}

.btn-primary {
    background: #ff9900;
    color: white;
}

.btn-primary:hover {
    background: #e88a00;
}

.btn-secondary {
    background: #232f3e;
    color: white;
}

.btn-secondary:hover {
    background: #131921;
}

.btn-outline {
    background: white;
    color: #232f3e;
    border: 2px solid #232f3e;
}

.btn-outline:hover {
    background: #232f3e;
    color: white;
}

@media (max-width: 768px) {
    .confirmation-wrapper {
        padding: 25px;
    }
    
    .order-info-grid {
        grid-template-columns: 1fr;
    }
    
    .steps-grid {
        grid-template-columns: 1fr;
    }
    
    .action-buttons {
        flex-direction: column;
    }
    
    .btn {
        width: 100%;
        justify-content: center;
    }
    
    .items-table {
        font-size: 0.9rem;
    }
    
    .article-cell img {
        width: 40px;
        height: 40px;
    }
}

@media print {
    .action-buttons {
        display: none;
    }
}
</style>

<?php require_once 'footer.php'; ?>
