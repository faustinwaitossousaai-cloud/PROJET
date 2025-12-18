<?php
// test_connexion.php
try {
    $pdo = new PDO(
        'mysql:host=localhost;dbname=ecombd;charset=utf8',
        'root',
        '',
        array(PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION)
    );
    
    echo "Connexion réussie à la base de données!<br>";
    
    // Test de requête
    $stmt = $pdo->query("SHOW TABLES");
    echo "Tables dans la base de données:<br>";
    while ($row = $stmt->fetch()) {
        echo "- " . $row[0] . "<br>";
    }
    
} catch (PDOException $e) {
    echo "Erreur de connexion: " . $e->getMessage();
}
?>