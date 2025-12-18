<?php
require_once 'header.php';

$success = '';
$error = '';

// Traitement du formulaire de contact
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = trim($_POST['nom'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $sujet = trim($_POST['sujet'] ?? '');
    $message = trim($_POST['message'] ?? '');
    
    // Validation des champs
    if (empty($nom) || empty($email) || empty($sujet) || empty($message)) {
        $error = 'Tous les champs sont obligatoires.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Veuillez entrer une adresse email valide.';
    } else {
        // Ici, vous pourriez ajouter le code pour envoyer l'email
        // Par exemple : mail($to, $sujet, $message, $headers);
        
        $success = 'Votre message a été envoyé avec succès. Nous vous répondrons dans les plus brefs délais.';
        // Réinitialiser les champs du formulaire
        $nom = $email = $sujet = $message = '';
    }
}
?>

<div class="page-container">
    <div class="contact-container">
        <h1>Contactez-nous</h1>
        
        <?php if ($success): ?>
            <div class="message success"><?php echo $success; ?></div>
        <?php elseif ($error): ?>
            <div class="message error"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <div class="contact-content">
            <div class="contact-info">
                <h2>Informations de contact</h2>
                <p><i class="fas fa-phone"></i> +221 77 123 45 67</p>
                <p><i class="fas fa-envelope"></i> contact@amazon.sn</p>
                <p><i class="fas fa-map-marker-alt"></i> Dakar, Sénégal</p>
                
                <h2>Heures d'ouverture</h2>
                <p>Lundi - Vendredi: 9h00 - 18h00</p>
                <p>Samedi: 10h00 - 16h00</p>
                <p>Dimanche: Fermé</p>
            </div>
            
            <form method="POST" class="contact-form">
                <div class="form-group">
                    <label for="nom">Nom complet *</label>
                    <input type="text" id="nom" name="nom" required 
                           value="<?php echo htmlspecialchars($nom ?? ''); ?>">
                </div>
                
                <div class="form-group">
                    <label for="email">Email *</label>
                    <input type="email" id="email" name="email" required
                           value="<?php echo htmlspecialchars($email ?? ''); ?>">
                </div>
                
                <div class="form-group">
                    <label for="sujet">Sujet *</label>
                    <input type="text" id="sujet" name="sujet" required
                           value="<?php echo htmlspecialchars($sujet ?? ''); ?>">
                </div>
                
                <div class="form-group">
                    <label for="message">Message *</label>
                    <textarea id="message" name="message" rows="6" required><?php 
                        echo htmlspecialchars($message ?? ''); 
                    ?></textarea>
                </div>
                
                <button type="submit" class="btn btn-primary">Envoyer le message</button>
            </form>
        </div>
    </div>
</div>

<style>
.page-container {
    max-width: 1200px;
    margin: 40px auto;
    padding: 0 15px;
}

.contact-container {
    background: #fff;
    border-radius: 8px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    padding: 30px;
}

.contact-container h1 {
    color: #232f3e;
    margin-bottom: 30px;
    text-align: center;
}

.contact-content {
    display: flex;
    flex-wrap: wrap;
    gap: 30px;
}

.contact-info, .contact-form {
    flex: 1;
    min-width: 300px;
}

.contact-info h2 {
    color: #232f3e;
    font-size: 1.5rem;
    margin: 20px 0 15px;
}

.contact-info p {
    margin: 10px 0;
    color: #555;
    display: flex;
    align-items: center;
}

.contact-info i {
    width: 24px;
    margin-right: 10px;
    color: #ff9900;
}

.contact-form .form-group {
    margin-bottom: 20px;
}

.contact-form label {
    display: block;
    margin-bottom: 8px;
    font-weight: 500;
    color: #333;
}

.contact-form input[type="text"],
.contact-form input[type="email"],
.contact-form textarea {
    width: 100%;
    padding: 10px 12px;
    border: 1px solid #ddd;
    border-radius: 4px;
    font-size: 14px;
    font-family: inherit;
}

.contact-form textarea {
    resize: vertical;
    min-height: 120px;
}

.btn-primary {
    background: #ff9900;
    color: #fff;
    border: none;
    padding: 12px 24px;
    border-radius: 4px;
    cursor: pointer;
    font-weight: 500;
    width: 100%;
    font-size: 16px;
    transition: background 0.3s;
}

.btn-primary:hover {
    background: #e88a00;
}

.message {
    padding: 12px;
    margin-bottom: 20px;
    border-radius: 4px;
    font-size: 14px;
}

.message.success {
    background-color: #e8f5e9;
    color: #2e7d32;
    border: 1px solid #c8e6c9;
}

.message.error {
    background-color: #ffebee;
    color: #c62828;
    border: 1px solid #ffcdd2;
}

@media (max-width: 768px) {
    .contact-content {
        flex-direction: column;
    }
    
    .contact-info, .contact-form {
        width: 100%;
    }
}
</style>

<?php require_once 'footer.php'; ?>
