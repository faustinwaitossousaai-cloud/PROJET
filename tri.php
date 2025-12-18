<?php
// tri.php
require_once 'header.php';
?>

<div class="form-container">
    <h2>Tri des articles par type</h2>
    
    <form method="get" action="">
        <div class="form-group">
            <label for="type">Type de produit :</label>
            <select id="type" name="type">
                <option value="">Sélectionnez un type</option>
                <option value="Electronique">Electronique</option>
                <option value="Electroménager">Electroménager</option>
                <option value="Vêtement">Vêtement</option>
                <option value="Jouet">Jouet</option>
            </select>
        </div>
        
        <button type="submit" class="btn">Trier</button>
    </form>
</div>

<?php
if (isset($_GET['type']) && !empty($_GET['type'])) {
    $type = $_GET['type'];
    
    try {
        $sql = "SELECT * FROM articles 
                WHERE type = ? 
                ORDER BY nom";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$type]);
        $articles = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        if (empty($articles)) {
            echo '<div class="message">Aucun article trouvé pour ce type.</div>';
        } else {
?>
<div class="table-container" style="margin-top: 30px;">
    <h3>Résultats du tri (Type: <?php echo htmlspecialchars($type); ?>)</h3>
    
    <table>
        <thead>
            <tr>
                <th>Nom</th>
                <th>Type</th>
                <th>Prix</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($articles as $article): ?>
            <tr>
                <td><?php echo htmlspecialchars($article['nom']); ?></td>
                <td><?php echo htmlspecialchars($article['type']); ?></td>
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