<?php
// recherche.php
require_once 'header.php';
?>

<div class="form-container">
    <h2>Recherche par prix</h2>
    
    <form method="get" action="">
        <div style="display: flex; gap: 20px; margin-bottom: 20px;">
            <div class="form-group" style="flex: 1;">
                <label for="prix_min">Prix Min :</label>
                <input type="number" id="prix_min" name="prix_min" min="0">
            </div>
            
            <div class="form-group" style="flex: 1;">
                <label for="prix_max">Prix Max :</label>
                <input type="number" id="prix_max" name="prix_max" min="0">
            </div>
        </div>
        
        <button type="submit" class="btn">Rechercher</button>
    </form>
</div>

<?php
if (isset($_GET['prix_min']) && isset($_GET['prix_max'])) {
    $prix_min = $_GET['prix_min'];
    $prix_max = $_GET['prix_max'];
    
    try {
        $sql = "SELECT * FROM articles 
                WHERE prix BETWEEN ? AND ? 
                ORDER BY prix";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$prix_min, $prix_max]);
        $articles = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        if (empty($articles)) {
            echo '<div class="message">Aucun article trouvé dans cette fourchette de prix.</div>';
        } else {
?>
<div class="table-container" style="margin-top: 30px;">
    <h3>Résultats de la recherche</h3>
    
    <table>
        <thead>
            <tr>
                <th>Nom</th>
                <th>Prix</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($articles as $article): ?>
            <tr>
                <td><?php echo htmlspecialchars($article['nom']); ?></td>
                <td><?php echo number_format($article['prix'], 0, ',', ' '); ?> FCFA</td>
                <td><a href="catalogue.php?id=<?php echo $article['id']; ?>" class="btn-small">Voir</a></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php
        }
    } catch (PDOException $e) {
        echo '<div class="message error">Erreur : ' . $e->getMessage() . '</div>';
    }
}
?>

<?php require_once 'footer.php'; ?>