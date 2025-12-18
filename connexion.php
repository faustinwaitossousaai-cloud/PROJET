<?php
// connexion.php
require_once 'header.php';
?>

<div class="form-container">
    <h2>Connexion</h2>
    
    <form method="post" action="traitement.php">
        <div class="form-group">
            <label for="email">Email :</label>
            <input type="email" id="email" name="email" required>
        </div>
        
        <div class="form-group">
            <label for="passwrd">Mot de passe :</label>
            <input type="password" id="passwrd" name="passwrd" required>
        </div>
        
        <button type="submit" class="btn">Se connecter</button>
    </form>
    
    <p style="margin-top: 20px;">
        Pas encore inscrit ? <a href="inscription.php">Inscrivez-vous ici</a>
    </p>
</div>

<?php require_once 'footer.php'; ?>