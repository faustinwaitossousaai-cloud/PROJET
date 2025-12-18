if (!file_exists("profil.php")) {
    // Créer le fichier profil.php
    $profil_content = <<<EOT
<?php
// Démarrer la session
session_start();

// Vérifier si l'utilisateur est connecté
if (!isset($_SESSION['user_id'])) {
    header('Location: connexion.php?redirect=profil.php');
    exit;
}

// Inclure le header
require_once 'header.php';

// Récupérer les informations de l'utilisateur depuis la session
$user_name = $_SESSION['user_name'] ?? 'Utilisateur';
$user_email = $_SESSION['user_email'] ?? 'Non défini';
$user_created_at = $_SESSION['user_created_at'] ?? date('Y-m-d H:i:s');
$user_phone = $_SESSION['user_phone'] ?? 'Non défini';
$user_address = $_SESSION['user_address'] ?? 'Non définie';
?>

<div class="profile-container">
    <div class="profile-header">
        <h1>Mon Profil</h1>
        <p>Gérez vos informations personnelles et vos préférences</p>
    </div>

    <div class="profile-content">
        <div class="profile-sidebar">
            <div class="profile-avatar">
                <img src="assets/images/default-avatar.png" alt="Photo de profil">
                <button class="change-avatar-btn">Changer de photo</button>
            </div>
            <nav class="profile-nav">
                <a href="#infos" class="active">Mes informations</a>
                <a href="#commandes">Mes commandes</a>
                <a href="#adresses">Mes adresses</a>
                <a href="#securite">Sécurité</a>
                <a href="#preferences">Préférences</a>
            </nav>
        </div>

        <div class="profile-details">
            <section id="infos" class="profile-section active">
                <h2>Mes informations personnelles</h2>
                <div class="profile-info">
                    <div class="info-item">
                        <span class="info-label">Nom complet :</span>
                        <span class="info-value"><?php echo htmlspecialchars($user_name); ?></span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Email :</span>
                        <span class="info-value"><?php echo htmlspecialchars($user_email); ?></span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Téléphone :</span>
                        <span class="info-value"><?php echo htmlspecialchars($user_phone); ?></span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Adresse :</span>
                        <span class="info-value"><?php echo nl2br(htmlspecialchars($user_address)); ?></span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Membre depuis :</span>
                        <span class="info-value"><?php echo date('d/m/Y', strtotime($user_created_at)); ?></span>
                    </div>
                </div>
                <div class="profile-actions">
                    <a href="modifier-profil.php" class="btn btn-primary">Modifier mon profil</a>
                </div>
            </section>
        </div>
    </div>
</div>

<style>
.profile-container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 20px;
}

.profile-header {
    text-align: center;
    margin-bottom: 30px;
}

.profile-header h1 {
    color: #232f3e;
    margin-bottom: 10px;
}

.profile-content {
    display: flex;
    gap: 30px;
}

.profile-sidebar {
    width: 250px;
    flex-shrink: 0;
}

.profile-avatar {
    text-align: center;
    margin-bottom: 20px;
}

.profile-avatar img {
    width: 150px;
    height: 150px;
    border-radius: 50%;
    object-fit: cover;
    border: 3px solid #f0c14b;
    margin-bottom: 10px;
}

.change-avatar-btn {
    background: none;
    border: none;
    color: #0066c0;
    cursor: pointer;
    font-size: 14px;
}

.change-avatar-btn:hover {
    text-decoration: underline;
    color: #c45500;
}

.profile-nav {
    display: flex;
    flex-direction: column;
    gap: 10px;
    background: #fff;
    padding: 20px;
    border-radius: 8px;
    box-shadow: 0 2px 5px rgba(0,0,0,0.1);
}

.profile-nav a {
    padding: 10px;
    color: #0066c0;
    text-decoration: none;
    border-radius: 4px;
}

.profile-nav a:hover {
    background-color: #f5f5f5;
}

.profile-nav a.active {
    background-color: #f0f7ff;
    color: #0066c0;
    font-weight: bold;
}

.profile-details {
    flex-grow: 1;
    background: #fff;
    padding: 30px;
    border-radius: 8px;
    box-shadow: 0 2px 5px rgba(0,0,0,0.1);
}

.profile-section {
    display: none;
}

.profile-section.active {
    display: block;
}

.profile-info {
    display: grid;
    gap: 20px;
}

.info-item {
    display: flex;
    padding: 15px 0;
    border-bottom: 1px solid #eee;
}

.info-label {
    font-weight: bold;
    width: 200px;
    color: #555;
}

.info-value {
    flex-grow: 1;
}

.profile-actions {
    margin-top: 30px;
    display: flex;
    gap: 15px;
}

.btn {
    padding: 10px 20px;
    border: none;
    border-radius: 4px;
    cursor: pointer;
    font-size: 14px;
    text-decoration: none;
    display: inline-block;
    text-align: center;
}

.btn-primary {
    background-color: #f0c14b;
    color: #111;
}

.btn-primary:hover {
    background-color: #ddb347;
}

.btn-outline {
    background: none;
    border: 1px solid #ddd;
    color: #111;
}

.btn-outline:hover {
    background-color: #f7f7f7;
}

@media (max-width: 768px) {
    .profile-content {
        flex-direction: column;
    }
    
    .profile-sidebar {
        width: 100%;
    }
    
    .info-item {
        flex-direction: column;
        gap: 5px;
    }
    
    .info-label {
        width: 100%;
    }
}
</style>

<?php
// Inclure le footer
require_once 'footer.php';
?>
EOT;

    file_put_contents("profil.php", $profil_content);
    echo "Page de profil créée avec succès : <a href='profil.php'>Voir mon profil</a><br>";
} else {
    echo "La page de profil existe déjà : <a href='profil.php'>Voir mon profil</a><br>";
}