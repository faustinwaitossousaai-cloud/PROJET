<?php
// inscription.php
require_once 'header.php';
?>

<div class="form-container">
    <h2>Inscription</h2>
    
    <form method="post" action="insertion.php">
        <div class="form-group">
            <label for="nom">Nom :</label>
            <input type="text" id="nom" name="nom" required>
        </div>
        
        <div class="form-group">
            <label for="prenom">Prénom :</label>
            <input type="text" id="prenom" name="prenom" required>
        </div>
        
        <div class="form-group">
            <label for="adresse">Adresse :</label>
            <input type="text" id="adresse" name="adresse" required>
        </div>
        
        <div class="form-group">
            <label for="ville">Ville :</label>
            <input type="text" id="ville" name="ville" required>
        </div>
        
        <div class="form-group">
            <label for="email">Email :</label>
            <input type="email" id="email" name="email" required>
        </div>
        
        <div class="form-group">
            <label for="passwrd">Mot de passe :</label>
            <input type="password" id="passwrd" name="passwrd" required>
        </div>
        
        <button type="submit" class="btn">S'enregistrer</button>
    </form>
    
    <p style="margin-top: 20px;">
        Déjà inscrit ? <a href="connexion.php">Connectez-vous ici</a>
    </p>
</div>

<?php require_once 'footer.php'; ?>