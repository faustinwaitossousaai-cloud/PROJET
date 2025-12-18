<?php
// Démarrer la session et inclure le header en premier
session_start();
ob_start(); // Démarrer la mise en mémoire tampon de sortie
require_once 'config.php';

// Vérifier si l'utilisateur est connecté
if (!estConnecte()) {
    header('Location: connexion.php?redirect=vendeur.php');
    exit;
}

// Inclure le header après les redirections
require_once 'header.php';

$success = '';
$error = '';

// Traitement du formulaire de vente
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Récupération des données du formulaire
    $titre = trim($_POST['titre'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $prix = floatval(str_replace(',', '.', $_POST['prix'] ?? '0'));
    $categorie = trim($_POST['categorie'] ?? '');
    
    // Validation des données
    if (empty($titre) || empty($description) || $prix <= 0 || empty($categorie)) {
        $error = 'Tous les champs sont obligatoires et le prix doit être supérieur à 0.';
    } else {
        try {
            // Gestion de l'upload de l'image
            $nom_fichier = '';
            if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
                $dossier_upload = 'images/';
                $extension = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
                $nom_fichier = uniqid('img_') . '.' . $extension;
                $chemin_upload = $dossier_upload . $nom_fichier;
                
                if (!move_uploaded_file($_FILES['image']['tmp_name'], $chemin_upload)) {
                    throw new Exception("Erreur lors de l'upload de l'image.");
                }
            }
            
            // Insertion en base de données
            $sql = "INSERT INTO articles (nom, description, prix, categorie, photo, vendeur_id) 
                    VALUES (:nom, :description, :prix, :categorie, :photo, :vendeur_id)";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                'nom' => $titre,
                'description' => $description,
                'prix' => $prix,
                'categorie' => $categorie,
                'photo' => $nom_fichier,
                'vendeur_id' => $_SESSION['user_id']
            ]);
            
            $success = 'Votre article a été mis en ligne avec succès !';
        } catch (Exception $e) {
            $error = 'Une erreur est survenue : ' . $e->getMessage();
        }
    }
}
?>

<div class="seller-section">
    <h2 class="section-title">Vendre sur Amazon</h2>
    
    <?php if ($success): ?>
        <div class="message success"><?php echo $success; ?></div>
    <?php endif; ?>
    
    <?php if ($error): ?>
        <div class="message error"><?php echo $error; ?></div>
    <?php endif; ?>
    
    <div class="seller-form-container">
        <form action="vendeur.php" method="post" enctype="multipart/form-data" class="seller-form">
            <div class="form-group">
                <label for="titre">Titre de l'article *</label>
                <input type="text" id="titre" name="titre" required class="form-control" 
                       value="<?php echo htmlspecialchars($_POST['titre'] ?? ''); ?>">
            </div>
            
            <div class="form-group">
                <label for="description">Description détaillée *</label>
                <textarea id="description" name="description" rows="5" required class="form-control"><?php 
                    echo htmlspecialchars($_POST['description'] ?? ''); 
                ?></textarea>
            </div>
            
            <div class="form-row">
                <div class="form-group">
                    <label for="prix">Prix (FCFA) *</label>
                    <input type="number" id="prix" name="prix" step="0.01" min="0" required 
                           class="form-control" value="<?php echo htmlspecialchars($_POST['prix'] ?? ''); ?>">
                </div>
                
                <div class="form-group">
                    <label for="categorie">Catégorie *</label>
                    <select id="categorie" name="categorie" required class="form-control">
                        <option value="">Sélectionnez une catégorie</option>
                        <option value="Electronique" <?php echo (isset($_POST['categorie']) && $_POST['categorie'] === 'Electronique') ? 'selected' : ''; ?>>Électronique</option>
                        <option value="Informatique" <?php echo (isset($_POST['categorie']) && $_POST['categorie'] === 'Informatique') ? 'selected' : ''; ?>>Informatique</option>
                        <option value="Mode" <?php echo (isset($_POST['categorie']) && $_POST['categorie'] === 'Mode') ? 'selected' : ''; ?>>Mode</option>
                        <option value="Maison" <?php echo (isset($_POST['categorie']) && $_POST['categorie'] === 'Maison') ? 'selected' : ''; ?>>Maison</option>
                        <option value="Beaute" <?php echo (isset($_POST['categorie']) && $_POST['categorie'] === 'Beaute') ? 'selected' : ''; ?>>Beauté</option>
                        <option value="Autre" <?php echo (isset($_POST['categorie']) && $_POST['categorie'] === 'Autre') ? 'selected' : ''; ?>>Autre</option>
                    </select>
                </div>
            </div>
            
            <div class="form-group">
                <label for="image">Photo de l'article *</label>
                <input type="file" id="image" name="image" accept="image/*" required class="form-control">
                <small class="form-text text-muted">Formats acceptés : JPG, PNG, GIF (max 2Mo)</small>
            </div>
            
            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Mettre en vente</button>
                <button type="reset" class="btn btn-secondary">Réinitialiser</button>
            </div>
        </form>
        
        <div class="seller-info">
            <h3>Pourquoi vendre sur Amazon ?</h3>
            <ul class="benefits-list">
                <li><i class="fas fa-check-circle"></i> Accès à des millions de clients</li>
                <li><i class="fas fa-check-circle"></i> Outils de gestion des ventes</li>
                <li><i class="fas fa-check-circle"></i> Paiement sécurisé</li>
                <li><i class="fas fa-check-circle"></i> Support client dédié</li>
            </ul>
            
            <div class="seller-stats">
                <div class="stat-item">
                    <div class="stat-value">+5000</div>
                    <div class="stat-label">Vendeurs actifs</div>
                </div>
                <div class="stat-item">
                    <div class="stat-value">+1M</div>
                    <div class="stat-label">Produits vendus</div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.seller-section {
    max-width: 1200px;
    margin: 0 auto;
    padding: 30px 15px;
}

.seller-form-container {
    display: flex;
    gap: 40px;
    margin-top: 30px;
}

.seller-form {
    flex: 1;
    background: #fff;
    padding: 30px;
    border-radius: 8px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
}

.form-group {
    margin-bottom: 20px;
}

.form-row {
    display: flex;
    gap: 20px;
}

.form-row .form-group {
    flex: 1;
}

label {
    display: block;
    margin-bottom: 8px;
    font-weight: 500;
    color: #333;
}

.form-control {
    width: 100%;
    padding: 10px 12px;
    border: 1px solid #ddd;
    border-radius: 4px;
    font-size: 14px;
}

textarea.form-control {
    min-height: 120px;
    resize: vertical;
}

.btn {
    display: inline-block;
    padding: 10px 20px;
    border: none;
    border-radius: 4px;
    font-weight: 500;
    cursor: pointer;
    text-align: center;
    transition: all 0.3s;
}

.btn-primary {
    background: #f0c14b;
    color: #111;
    border: 1px solid #a88734;
}

.btn-primary:hover {
    background: #f7ca00;
}

.btn-secondary {
    background: #f7f8fa;
    color: #0f1111;
    border: 1px solid #d5d9d9;
    margin-left: 10px;
}

.btn-secondary:hover {
    background: #e7e9ec;
}

.seller-info {
    width: 300px;
    background: #f7f8fa;
    padding: 25px;
    border-radius: 8px;
    border: 1px solid #ddd;
}

.benefits-list {
    list-style: none;
    padding: 0;
    margin: 20px 0;
}

.benefits-list li {
    margin-bottom: 12px;
    padding-left: 25px;
    position: relative;
}

.benefits-list i {
    position: absolute;
    left: 0;
    top: 3px;
    color: #067d62;
}

.seller-stats {
    display: flex;
    justify-content: space-between;
    margin-top: 30px;
    padding-top: 20px;
    border-top: 1px solid #ddd;
}

.stat-item {
    text-align: center;
}

.stat-value {
    font-size: 24px;
    font-weight: 700;
    color: #232f3e;
}

.stat-label {
    font-size: 14px;
    color: #565959;
}

@media (max-width: 768px) {
    .seller-form-container {
        flex-direction: column;
    }
    
    .seller-info {
        width: 100%;
        margin-top: 30px;
    }
    
    .form-row {
        flex-direction: column;
        gap: 0;
    }
}
</style>

<?php require_once 'footer.php'; ?>
