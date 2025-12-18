<?php
require_once 'config.php';

// Désactiver la mise en mémoire tampon de sortie
if (ob_get_level()) ob_clean();

header('Content-Type: text/html; charset=utf-8');

try {
    // Vérifier si la table articles existe
    $tableExists = $pdo->query("SHOW TABLES LIKE 'articles'");
    
    if ($tableExists->rowCount() == 0) {
        die("La table 'articles' n'existe pas. Veuillez d'abord créer la table.");
    }
    
    // Colonnes à ajouter avec leur définition SQL
    $columnsToAdd = [
        'promotion' => "ALTER TABLE articles ADD COLUMN IF NOT EXISTS promotion TINYINT UNSIGNED DEFAULT 0",
        'date_ajout' => "ALTER TABLE articles ADD COLUMN IF NOT EXISTS date_ajout TIMESTAMP DEFAULT CURRENT_TIMESTAMP",
        'vendeur_id' => "ALTER TABLE articles ADD COLUMN IF NOT EXISTS vendeur_id INT UNSIGNED DEFAULT NULL"
    ];
    
    // Vérifier et ajouter chaque colonne manquante
    foreach ($columnsToAdd as $column => $sql) {
        $check = $pdo->query("SHOW COLUMNS FROM articles LIKE '$column'");
        if ($check->rowCount() == 0) {
            $pdo->exec($sql);
            echo "<p class='success'>Colonne '$column' ajoutée avec succès.</p>";
        } else {
            echo "<p>La colonne '$column' existe déjà.</p>";
        }
    }
    
    // Mettre à jour la date d'ajout pour les articles existants
    $pdo->exec("UPDATE articles SET date_ajout = NOW() WHERE date_ajout IS NULL");
    
    // Ajouter des données de test si nécessaire
    $count = $pdo->query("SELECT COUNT(*) FROM articles WHERE promotion > 0")->fetchColumn();
    if ($count == 0) {
        $pdo->exec("UPDATE articles SET promotion = 20 WHERE id IN (1, 3, 5) LIMIT 3");
        echo "<p class='success'>Promotions de test ajoutées.</p>";
    }
    
    echo "<p class='success'>Mise à jour de la base de données terminée avec succès.</p>";
    
} catch (PDOException $e) {
    die("<p class='error'>Erreur lors de la mise à jour de la base de données : " . $e->getMessage() . "</p>");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Mise à jour de la base de données</title>
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; margin: 20px; }
        .success { color: green; }
        .error { color: red; }
    </style>
</head>
<body>
    <h1>Mise à jour de la base de données</h1>
    <p class="success">La base de données a été mise à jour avec succès.</p>
    <p>Vous pouvez maintenant accéder à la page des <a href="promotions.php">promotions</a>.</p>
</body>
</html>
