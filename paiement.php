<?php
session_start();
ob_start();
require_once 'config.php';

if (!estConnecte()) {
    header('Location: connexion.php?redirect=paiement.php');
    exit;
}

if (empty($_SESSION['panier'])) {
    header('Location: panier.php');
    exit;
}

require_once 'header.php';

$client_id = getClientId();
$total = 0;

try {
    $stmt = $pdo->prepare("SELECT * FROM clients WHERE id = ?");
    $stmt->execute([$client_id]);
    $client = $stmt->fetch(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Erreur : " . $e->getMessage());
}

foreach ($_SESSION['panier'] as $item) {
    $total += $item['prix'] * $item['quantite'];
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['mode_paiement'])) {
    $mode_paiement = $_POST['mode_paiement'];
    $adresse_livraison = trim($_POST['adresse_livraison'] ?? '');
    $telephone = trim($_POST['telephone'] ?? '');
    
    if (empty($adresse_livraison) || empty($telephone)) {
        $error = "Veuillez remplir tous les champs obligatoires.";
    } else {
        try {
            $pdo->beginTransaction();
            
            $sql = "INSERT INTO commandes (id_client, date_commande, statut, mode_paiement, adresse_livraison, telephone) 
                    VALUES (?, NOW(), 'en_attente', ?, ?, ?)";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$client_id, $mode_paiement, $adresse_livraison, $telephone]);
            
            $commande_id = $pdo->lastInsertId();
            
            foreach ($_SESSION['panier'] as $item) {
                $sql = "INSERT INTO ligne_commandes (id_commande, id_article, quantité, prix_unitaire, total) 
                        VALUES (?, ?, ?, ?, ?)";
                $stmt = $pdo->prepare($sql);
                $total_ligne = $item['prix'] * $item['quantite'];
                $stmt->execute([$commande_id, $item['id'], $item['quantite'], $item['prix'], $total_ligne]);
            }
            
            $pdo->commit();
            
            $_SESSION['panier'] = [];
            $_SESSION['commande_id'] = $commande_id;
            
            header('Location: confirmation-commande.php');
            exit;
            
        } catch (PDOException $e) {
            $pdo->rollBack();
            $error = "Erreur lors de la création de la commande : " . $e->getMessage();
        }
    }
}
?>

<div class="payment-container">
    <div class="payment-wrapper">
        <h1><i class="fas fa-credit-card"></i> Finaliser votre commande</h1>
        
        <?php if ($error): ?>
            <div class="message error"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <div class="payment-layout">
            <!-- Colonne gauche : Formulaire de paiement -->
            <div class="payment-form-section">
                <form method="POST" action="" class="payment-form" id="paymentForm">
                    
                    <!-- Informations de livraison -->
                    <div class="form-section">
                        <h2><i class="fas fa-shipping-fast"></i> Informations de livraison</h2>
                        
                        <div class="form-group">
                            <label for="nom_complet">Nom complet *</label>
                            <input type="text" id="nom_complet" name="nom_complet" 
                                   value="<?php echo htmlspecialchars($client['prenom'] . ' ' . $client['nom']); ?>" 
                                   readonly class="readonly-input">
                        </div>
                        
                        <div class="form-group">
                            <label for="email">Email *</label>
                            <input type="email" id="email" name="email" 
                                   value="<?php echo htmlspecialchars($client['email']); ?>" 
                                   readonly class="readonly-input">
                        </div>
                        
                        <div class="form-group">
                            <label for="telephone">Téléphone *</label>
                            <input type="tel" id="telephone" name="telephone" 
                                   placeholder="+235 XX XX XX XX" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="adresse_livraison">Adresse de livraison *</label>
                            <textarea id="adresse_livraison" name="adresse_livraison" 
                                      rows="3" required 
                                      placeholder="Rue, quartier, ville..."></textarea>
                        </div>
                    </div>
                    
                    <!-- Sélection du mode de paiement -->
                    <div class="form-section">
                        <h2><i class="fas fa-wallet"></i> Choisissez votre mode de paiement</h2>
                        
                        <div class="payment-methods-grid">
                            <!-- Carte bancaire -->
                            <label class="payment-method-card">
                                <input type="radio" name="mode_paiement" value="carte_bancaire" required>
                                <div class="payment-method-content">
                                    <div class="payment-method-icon">
                                        <i class="fas fa-credit-card"></i>
                                    </div>
                                    <div class="payment-method-info">
                                        <h3>Carte Bancaire</h3>
                                        <p>Visa, Mastercard</p>
                                        <div class="card-icons">
                                            <i class="fab fa-cc-visa"></i>
                                            <i class="fab fa-cc-mastercard"></i>
                                        </div>
                                    </div>
                                </div>
                            </label>
                            
                            <!-- PayPal -->
                            <label class="payment-method-card">
                                <input type="radio" name="mode_paiement" value="paypal">
                                <div class="payment-method-content">
                                    <div class="payment-method-icon paypal">
                                        <i class="fab fa-paypal"></i>
                                    </div>
                                    <div class="payment-method-info">
                                        <h3>PayPal</h3>
                                        <p>Paiement sécurisé</p>
                                    </div>
                                </div>
                            </label>
                            
                            <!-- Orange Money -->
                            <label class="payment-method-card">
                                <input type="radio" name="mode_paiement" value="orange_money">
                                <div class="payment-method-content">
                                    <div class="payment-method-icon orange">
                                        <i class="fas fa-mobile-alt"></i>
                                    </div>
                                    <div class="payment-method-info">
                                        <h3>Orange Money</h3>
                                        <p>Mobile Money</p>
                                    </div>
                                </div>
                            </label>
                            
                            <!-- MTN Mobile Money -->
                            <label class="payment-method-card">
                                <input type="radio" name="mode_paiement" value="mtn_money">
                                <div class="payment-method-content">
                                    <div class="payment-method-icon mtn">
                                        <i class="fas fa-money-bill-wave"></i>
                                    </div>
                                    <div class="payment-method-info">
                                        <h3>MTN Mobile Money</h3>
                                        <p>Mobile Money</p>
                                    </div>
                                </div>
                            </label>
                            
                            <!-- Airtel Money -->
                            <label class="payment-method-card">
                                <input type="radio" name="mode_paiement" value="airtel_money">
                                <div class="payment-method-content">
                                    <div class="payment-method-icon airtel">
                                        <i class="fas fa-wallet"></i>
                                    </div>
                                    <div class="payment-method-info">
                                        <h3>Airtel Money</h3>
                                        <p>Mobile Money</p>
                                    </div>
                                </div>
                            </label>
                            
                            <!-- Paiement à la livraison -->
                            <label class="payment-method-card">
                                <input type="radio" name="mode_paiement" value="cash_livraison">
                                <div class="payment-method-content">
                                    <div class="payment-method-icon cash">
                                        <i class="fas fa-hand-holding-usd"></i>
                                    </div>
                                    <div class="payment-method-info">
                                        <h3>Paiement à la livraison</h3>
                                        <p>Espèces ou carte</p>
                                    </div>
                                </div>
                            </label>
                        </div>
                    </div>
                    
                    <button type="submit" class="btn-confirm-payment">
                        <i class="fas fa-lock"></i> Confirmer et payer <?php echo number_format($total, 0, ',', ' '); ?> FCFA
                    </button>
                </form>
            </div>
            
            <!-- Colonne droite : Récapitulatif de la commande -->
            <div class="order-summary">
                <h2>Récapitulatif de la commande</h2>
                
                <div class="summary-items">
                    <?php foreach ($_SESSION['panier'] as $item): ?>
                    <div class="summary-item">
                        <img src="images/<?php echo htmlspecialchars($item['photo']); ?>" 
                             alt="<?php echo htmlspecialchars($item['nom']); ?>">
                        <div class="summary-item-info">
                            <h4><?php echo htmlspecialchars($item['nom']); ?></h4>
                            <p>Quantité: <?php echo $item['quantite']; ?></p>
                        </div>
                        <div class="summary-item-price">
                            <?php echo number_format($item['prix'] * $item['quantite'], 0, ',', ' '); ?> FCFA
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
                
                <div class="summary-totals">
                    <div class="summary-row">
                        <span>Sous-total</span>
                        <span><?php echo number_format($total, 0, ',', ' '); ?> FCFA</span>
                    </div>
                    <div class="summary-row">
                        <span>Frais de livraison</span>
                        <span class="free">GRATUIT</span>
                    </div>
                    <div class="summary-row total">
                        <span>Total</span>
                        <span><?php echo number_format($total, 0, ',', ' '); ?> FCFA</span>
                    </div>
                </div>
                
                <div class="security-badges">
                    <div class="badge">
                        <i class="fas fa-lock"></i>
                        <span>Paiement sécurisé</span>
                    </div>
                    <div class="badge">
                        <i class="fas fa-shield-alt"></i>
                        <span>Protection acheteur</span>
                    </div>
                    <div class="badge">
                        <i class="fas fa-truck"></i>
                        <span>Livraison garantie</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.payment-container {
    max-width: 1400px;
    margin: 40px auto;
    padding: 0 15px;
}

.payment-wrapper h1 {
    color: #232f3e;
    margin-bottom: 30px;
    display: flex;
    align-items: center;
    gap: 10px;
}

.payment-layout {
    display: grid;
    grid-template-columns: 1fr 400px;
    gap: 30px;
}

.payment-form-section {
    background: #fff;
    border-radius: 8px;
    padding: 30px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
}

.form-section {
    margin-bottom: 30px;
    padding-bottom: 30px;
    border-bottom: 1px solid #e7e7e7;
}

.form-section:last-of-type {
    border-bottom: none;
}

.form-section h2 {
    color: #232f3e;
    font-size: 1.3rem;
    margin-bottom: 20px;
    display: flex;
    align-items: center;
    gap: 10px;
}

.form-group {
    margin-bottom: 20px;
}

.form-group label {
    display: block;
    margin-bottom: 8px;
    font-weight: 500;
    color: #333;
}

.form-group input,
.form-group textarea {
    width: 100%;
    padding: 12px 15px;
    border: 1px solid #ddd;
    border-radius: 4px;
    font-size: 14px;
    font-family: inherit;
}

.readonly-input {
    background: #f5f5f5;
    cursor: not-allowed;
}

.payment-methods-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 15px;
}

.payment-method-card {
    border: 2px solid #ddd;
    border-radius: 8px;
    padding: 15px;
    cursor: pointer;
    transition: all 0.3s;
    position: relative;
}

.payment-method-card:hover {
    border-color: #ff9900;
    box-shadow: 0 3px 10px rgba(255, 153, 0, 0.2);
}

.payment-method-card input[type="radio"] {
    position: absolute;
    opacity: 0;
}

.payment-method-card input[type="radio"]:checked + .payment-method-content {
    border-color: #ff9900;
}

.payment-method-card input[type="radio"]:checked ~ .payment-method-content::before {
    content: "✓";
    position: absolute;
    top: 10px;
    right: 10px;
    background: #ff9900;
    color: white;
    width: 24px;
    height: 24px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: bold;
}

.payment-method-content {
    display: flex;
    align-items: center;
    gap: 15px;
    position: relative;
}

.payment-method-icon {
    width: 50px;
    height: 50px;
    background: #f5f5f5;
    border-radius: 8px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 24px;
    color: #666;
}

.payment-method-icon.paypal { color: #003087; }
.payment-method-icon.orange { color: #ff7900; }
.payment-method-icon.mtn { color: #ffcb05; }
.payment-method-icon.airtel { color: #ed1c24; }
.payment-method-icon.cash { color: #27ae60; }

.payment-method-info h3 {
    margin: 0 0 5px;
    font-size: 1rem;
    color: #232f3e;
}

.payment-method-info p {
    margin: 0;
    font-size: 0.85rem;
    color: #666;
}

.card-icons {
    display: flex;
    gap: 8px;
    margin-top: 5px;
    font-size: 20px;
}

.btn-confirm-payment {
    width: 100%;
    padding: 15px;
    background: #ff9900;
    color: white;
    border: none;
    border-radius: 8px;
    font-size: 1.1rem;
    font-weight: 600;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
    transition: background 0.3s;
}

.btn-confirm-payment:hover {
    background: #e88a00;
}

/* Récapitulatif de commande */
.order-summary {
    background: #fff;
    border-radius: 8px;
    padding: 25px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    height: fit-content;
    position: sticky;
    top: 20px;
}

.order-summary h2 {
    color: #232f3e;
    font-size: 1.3rem;
    margin-bottom: 20px;
}

.summary-items {
    max-height: 300px;
    overflow-y: auto;
    margin-bottom: 20px;
}

.summary-item {
    display: flex;
    gap: 15px;
    padding: 15px 0;
    border-bottom: 1px solid #f0f0f0;
}

.summary-item img {
    width: 60px;
    height: 60px;
    object-fit: contain;
    border-radius: 4px;
}

.summary-item-info {
    flex: 1;
}

.summary-item-info h4 {
    margin: 0 0 5px;
    font-size: 0.95rem;
    color: #232f3e;
}

.summary-item-info p {
    margin: 0;
    font-size: 0.85rem;
    color: #666;
}

.summary-item-price {
    font-weight: 600;
    color: #ff9900;
}

.summary-totals {
    padding: 20px 0;
    border-top: 2px solid #e7e7e7;
}

.summary-row {
    display: flex;
    justify-content: space-between;
    margin-bottom: 12px;
    font-size: 0.95rem;
}

.summary-row.total {
    font-size: 1.3rem;
    font-weight: 700;
    color: #232f3e;
    padding-top: 15px;
    border-top: 1px solid #e7e7e7;
}

.free {
    color: #27ae60;
    font-weight: 600;
}

.security-badges {
    display: flex;
    flex-direction: column;
    gap: 10px;
    margin-top: 20px;
    padding-top: 20px;
    border-top: 1px solid #e7e7e7;
}

.badge {
    display: flex;
    align-items: center;
    gap: 10px;
    font-size: 0.85rem;
    color: #666;
}

.badge i {
    color: #27ae60;
}

.message {
    padding: 15px;
    border-radius: 4px;
    margin-bottom: 20px;
}

.message.error {
    background: #ffebee;
    color: #c62828;
    border: 1px solid #ffcdd2;
}

/* Responsive */
@media (max-width: 1024px) {
    .payment-layout {
        grid-template-columns: 1fr;
    }
    
    .order-summary {
        position: static;
    }
    
    .payment-methods-grid {
        grid-template-columns: 1fr;
    }
}

@media (max-width: 768px) {
    .payment-form-section {
        padding: 20px;
    }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const paymentCards = document.querySelectorAll('.payment-method-card');
    
    paymentCards.forEach(card => {
        card.addEventListener('click', function() {
            const radio = this.querySelector('input[type="radio"]');
            radio.checked = true;
            
            paymentCards.forEach(c => c.classList.remove('selected'));
            this.classList.add('selected');
        });
    });
});
</script>

<?php require_once 'footer.php'; ?>
