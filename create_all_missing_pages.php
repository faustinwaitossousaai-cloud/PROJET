<?php
/**
 * Script pour créer automatiquement toutes les pages manquantes du footer
 */

// Liste de toutes les pages à créer avec leur contenu
$pages = [
    'flash-sales.php' => [
        'title' => 'Ventes Flash',
        'icon' => 'bolt',
        'description' => 'Profitez de nos ventes flash avec des réductions exceptionnelles pour une durée limitée !',
        'query' => "SELECT * FROM articles ORDER BY RAND() LIMIT 12"
    ],
    'cadeaux.php' => [
        'title' => 'Idées Cadeaux',
        'icon' => 'gift',
        'description' => 'Trouvez le cadeau parfait pour toutes les occasions.',
        'query' => "SELECT * FROM articles ORDER BY RAND() LIMIT 12"
    ],
    'mon-compte.php' => [
        'title' => 'Mon Profil',
        'icon' => 'user',
        'type' => 'account',
        'protected' => true
    ],
    'wishlist.php' => [
        'title' => 'Ma Liste de Souhaits',
        'icon' => 'heart',
        'type' => 'account',
        'protected' => true
    ],
    'historique.php' => [
        'title' => 'Historique des Achats',
        'icon' => 'history',
        'type' => 'account',
        'protected' => true
    ],
    'recommandations.php' => [
        'title' => 'Recommandations',
        'icon' => 'lightbulb',
        'description' => 'Produits recommandés spécialement pour vous.',
        'query' => "SELECT * FROM articles ORDER BY RAND() LIMIT 12"
    ],
    'parametres.php' => [
        'title' => 'Paramètres du Compte',
        'icon' => 'cog',
        'type' => 'account',
        'protected' => true
    ],
    'faq.php' => [
        'title' => 'Questions Fréquentes (FAQ)',
        'icon' => 'question',
        'type' => 'info'
    ],
    'guide-achat.php' => [
        'title' => 'Guide d\'Achat',
        'icon' => 'book',
        'type' => 'info'
    ],
    'retours.php' => [
        'title' => 'Retours et Remboursements',
        'icon' => 'exchange-alt',
        'type' => 'info'
    ],
    'garantie.php' => [
        'title' => 'Garanties',
        'icon' => 'shield-alt',
        'type' => 'info'
    ],
    'a-propos.php' => [
        'title' => 'Qui Sommes-Nous',
        'icon' => 'info-circle',
        'type' => 'info'
    ],
    'carrieres.php' => [
        'title' => 'Carrières',
        'icon' => 'briefcase',
        'type' => 'info'
    ],
    'presse.php' => [
        'title' => 'Presse',
        'icon' => 'newspaper',
        'type' => 'info'
    ],
    'blog.php' => [
        'title' => 'Blog TECH.CCNA65',
        'icon' => 'blog',
        'type' => 'info'
    ],
    'partenaires.php' => [
        'title' => 'Devenir Partenaire',
        'icon' => 'handshake',
        'type' => 'info'
    ]
];

$created = [];
$errors = [];

foreach ($pages as $filename => $config) {
    $filepath = __DIR__ . '/' . $filename;
    
    // Vérifier si le fichier existe déjà
    if (file_exists($filepath)) {
        $errors[] = "$filename existe déjà";
        continue;
    }
    
    // Générer le contenu selon le type de page
    $content = generatePageContent($config);
    
    // Créer le fichier
    if (file_put_contents($filepath, $content)) {
        $created[] = $filename;
    } else {
        $errors[] = "Impossible de créer $filename";
    }
}

function generatePageContent($config) {
    $title = $config['title'];
    $icon = $config['icon'];
    $type = $config['type'] ?? 'product';
    $protected = $config['protected'] ?? false;
    
    $content = "<?php\n";
    
    if ($protected) {
        $content .= "session_start();\n";
        $content .= "ob_start();\n";
        $content .= "require_once 'config.php';\n\n";
        $content .= "if (!estConnecte()) {\n";
        $content .= "    header('Location: connexion.php?redirect=" . basename($config['title']) . "');\n";
        $content .= "    exit;\n";
        $content .= "}\n\n";
    }
    
    $content .= "require_once 'header.php';\n";
    $content .= "?>\n\n";
    
    $content .= "<div class=\"page-container\">\n";
    $content .= "    <div class=\"content-wrapper\">\n";
    $content .= "        <h1><i class=\"fas fa-{$icon}\"></i> {$title}</h1>\n";
    
    if ($type === 'product' && isset($config['query'])) {
        $content .= generateProductListing($config);
    } elseif ($type === 'account') {
        $content .= generateAccountPage($config);
    } else {
        $content .= generateInfoPage($config);
    }
    
    $content .= "    </div>\n";
    $content .= "</div>\n\n";
    $content .= "<style>\n";
    $content .= getPageStyles();
    $content .= "</style>\n\n";
    $content .= "<?php require_once 'footer.php'; ?>\n";
    
    return $content;
}

function generateProductListing($config) {
    $description = $config['description'] ?? '';
    $query = $config['query'];
    
    $content = "        <p class=\"page-description\">{$description}</p>\n\n";
    $content .= "        <?php\n";
    $content .= "        try {\n";
    $content .= "            \$sql = \"{$query}\";\n";
    $content .= "            \$stmt = \$pdo->query(\$sql);\n";
    $content .= "            \$articles = \$stmt->fetchAll(PDO::FETCH_ASSOC);\n";
    $content .= "        ?>\n\n";
    $content .= "        <?php if (empty(\$articles)): ?>\n";
    $content .= "            <div class=\"message info\">Aucun produit disponible pour le moment.</div>\n";
    $content .= "        <?php else: ?>\n";
    $content .= "            <div class=\"products-grid\">\n";
    $content .= "                <?php foreach (\$articles as \$article): ?>\n";
    $content .= "                <div class=\"product-card\">\n";
    $content .= "                    <a href=\"catalogue.php?id=<?php echo \$article['id']; ?>\">\n";
    $content .= "                        <img src=\"images/<?php echo htmlspecialchars(\$article['photo']); ?>\" \n";
    $content .= "                             alt=\"<?php echo htmlspecialchars(\$article['nom']); ?>\" \n";
    $content .= "                             class=\"product-image\">\n";
    $content .= "                        <div class=\"product-info\">\n";
    $content .= "                            <h3 class=\"product-name\"><?php echo htmlspecialchars(\$article['nom']); ?></h3>\n";
    $content .= "                            <p class=\"product-price\"><?php echo number_format(\$article['prix'], 0, ',', ' '); ?> FCFA</p>\n";
    $content .= "                            <span class=\"btn\">Voir détails</span>\n";
    $content .= "                        </div>\n";
    $content .= "                    </a>\n";
    $content .= "                </div>\n";
    $content .= "                <?php endforeach; ?>\n";
    $content .= "            </div>\n";
    $content .= "        <?php endif; ?>\n\n";
    $content .= "        <?php\n";
    $content .= "        } catch (PDOException \$e) {\n";
    $content .= "            echo '<div class=\"message error\">Erreur : ' . \$e->getMessage() . '</div>';\n";
    $content .= "        }\n";
    $content .= "        ?>\n";
    
    return $content;
}

function generateAccountPage($config) {
    $title = $config['title'];
    
    $content = "        <div class=\"account-section\">\n";
    $content .= "            <p>Bienvenue dans votre espace {$title}.</p>\n";
    $content .= "            <p>Cette fonctionnalité est en cours de développement.</p>\n";
    $content .= "            <a href=\"index.php\" class=\"btn\">Retour à l'accueil</a>\n";
    $content .= "        </div>\n";
    
    return $content;
}

function generateInfoPage($config) {
    $title = $config['title'];
    
    $content = "        <div class=\"info-section\">\n";
    $content .= "            <p>Bienvenue sur la page {$title}.</p>\n";
    $content .= "            <p>Cette page est en cours de construction. Revenez bientôt pour plus d'informations.</p>\n";
    $content .= "            <a href=\"index.php\" class=\"btn\">Retour à l'accueil</a>\n";
    $content .= "        </div>\n";
    
    return $content;
}

function getPageStyles() {
    return <<<CSS
.page-container {
    max-width: 1200px;
    margin: 40px auto;
    padding: 0 15px;
}

.content-wrapper {
    background: #fff;
    border-radius: 8px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    padding: 30px;
}

.content-wrapper h1 {
    color: #232f3e;
    margin-bottom: 20px;
    display: flex;
    align-items: center;
    gap: 10px;
}

.page-description {
    color: #555;
    font-size: 1.1rem;
    margin-bottom: 30px;
    line-height: 1.6;
}

.account-section, .info-section {
    text-align: center;
    padding: 40px 20px;
}

.account-section p, .info-section p {
    font-size: 1.1rem;
    color: #555;
    margin-bottom: 15px;
}

.message {
    padding: 15px;
    border-radius: 4px;
    margin: 20px 0;
}

.message.info {
    background: #e3f2fd;
    color: #1976d2;
    border: 1px solid #90caf9;
}

.message.error {
    background: #ffebee;
    color: #c62828;
    border: 1px solid #ffcdd2;
}

@media (max-width: 768px) {
    .content-wrapper {
        padding: 20px;
    }
}
CSS;
}

?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Création des Pages - TECH.CCNA65</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 800px;
            margin: 50px auto;
            padding: 20px;
            background: #f5f5f5;
        }
        .container {
            background: white;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        h1 {
            color: #232f3e;
            margin-bottom: 20px;
        }
        .success {
            background: #e8f5e9;
            color: #2e7d32;
            padding: 15px;
            border-radius: 4px;
            margin: 10px 0;
            border-left: 4px solid #4caf50;
        }
        .error {
            background: #ffebee;
            color: #c62828;
            padding: 15px;
            border-radius: 4px;
            margin: 10px 0;
            border-left: 4px solid #f44336;
        }
        .file-list {
            list-style: none;
            padding: 0;
        }
        .file-list li {
            padding: 8px;
            margin: 5px 0;
            background: #f9f9f9;
            border-radius: 4px;
        }
        .file-list li:before {
            content: "✓ ";
            color: #4caf50;
            font-weight: bold;
            margin-right: 10px;
        }
        .btn {
            display: inline-block;
            background: #ff9900;
            color: white;
            padding: 12px 24px;
            text-decoration: none;
            border-radius: 4px;
            margin-top: 20px;
            transition: background 0.3s;
        }
        .btn:hover {
            background: #e88a00;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Création Automatique des Pages</h1>
        
        <?php if (!empty($created)): ?>
            <div class="success">
                <h3>✓ Pages créées avec succès (<?php echo count($created); ?>)</h3>
                <ul class="file-list">
                    <?php foreach ($created as $file): ?>
                        <li><?php echo $file; ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>
        
        <?php if (!empty($errors)): ?>
            <div class="error">
                <h3>⚠ Erreurs ou avertissements (<?php echo count($errors); ?>)</h3>
                <ul>
                    <?php foreach ($errors as $error): ?>
                        <li><?php echo $error; ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>
        
        <p><strong>Total de pages à créer :</strong> <?php echo count($pages); ?></p>
        <p><strong>Pages créées :</strong> <?php echo count($created); ?></p>
        <p><strong>Pages existantes ou erreurs :</strong> <?php echo count($errors); ?></p>
        
        <a href="index.php" class="btn">Retour à l'accueil</a>
        <a href="<?php echo $_SERVER['PHP_SELF']; ?>" class="btn" style="background: #666;">Actualiser</a>
    </div>
</body>
</html>
