<?php
// Chemin vers le dossier du projet
$project_path = __DIR__;

// Liste des pages à créer
$pages = [
    // Pages principales
    'achats.php' => 'Faire des achats',
    'tous-les-produits.php' => 'Tous les produits',
    'meilleures-ventes.php' => 'Meilleures ventes',
    'ventes-flash.php' => 'Ventes flash',
    'idees-cadeaux.php' => 'Idées cadeaux',
    
    // Pages de compte
    'mon-profil.php' => 'Mon profil',
    'mes-commandes.php' => 'Mes commandes',
    'liste-souhaits.php' => 'Liste de souhaits',
    'historique.php' => 'Historique',
    'recommandations.php' => 'Recommandations',
    'parametres.php' => 'Paramètres',
    
    // Pages d'aide
    'faq.php' => 'FAQ',
    'contact-24-7.php' => 'Contact 24/7',
    'guide-achat.php' => 'Guide d\'achat',
    'retours.php' => 'Retours faciles',
    'garanties.php' => 'Garanties',
    
    // Pages d'information
    'a-propos.php' => 'À propos',
    'qui-sommes-nous.php' => 'Qui sommes-nous',
    'carrieres.php' => 'Carrières',
    'presse.php' => 'Presse',
    'blog.php' => 'Blog TECH.CCNA65',
    'devenir-partenaire.php' => 'Devenir partenaire',
    'vendre.php' => 'Vendre sur TECH.CCNA65'
];

// Créer le dossier assets s'il n'existe pas
$assets_dirs = ['css', 'js', 'images'];
foreach ($assets_dirs as $dir) {
    if (!is_dir("$project_path/assets/$dir")) {
        mkdir("$project_path/assets/$dir", 0755, true);
    }
}

// Créer un fichier CSS de base s'il n'existe pas
if (!file_exists("$project_path/assets/css/style.css")) {
    $css_content = <<<EOT
/* Styles de base */
body {
    font-family: Arial, sans-serif;
    line-height: 1.6;
    margin: 0;
    padding: 0;
    background-color: #f4f4f4;
}
.container {
    width: 80%;
    margin: auto;
    overflow: hidden;
}
header {
    background: #232f3e;
    color: white;
    padding: 20px 0;
    min-height: 70px;
    border-bottom: 3px solid #f0c14b;
}
header a {
    color: #ffffff;
    text-decoration: none;
    text-transform: uppercase;
    font-size: 16px;
}
header ul {
    padding: 0;
    margin: 0;
    list-style: none;
    overflow: hidden;
}
header li {
    float: left;
    display: inline;
    padding: 0 20px 0 20px;
}
header #branding {
    float: left;
}
header #branding h1 {
    margin: 0;
}
header nav {
    float: right;
    margin-top: 10px;
}
header .highlight, header .current a {
    color: #f0c14b;
    font-weight: bold;
}
header a:hover {
    color: #f0c14b;
    font-weight: bold;
}
/* Styles du contenu principal */
#main {
    padding: 20px;
    min-height: 400px;
}
/* Styles du pied de page */
footer {
    padding: 20px;
    margin-top: 20px;
    background-color: #232f3e;
    color: #ffffff;
    text-align: center;
}
EOT;
    file_put_contents("$project_path/assets/css/style.css", $css_content);
}

// Créer un fichier JavaScript de base s'il n'existe pas
if (!file_exists("$project_path/assets/js/main.js")) {
    $js_content = <<<EOT
// JavaScript de base
document.addEventListener('DOMContentLoaded', function() {
    console.log('Site TECH.CCNA65 chargé');
});
EOT;
    file_put_contents("$project_path/assets/js/main.js", $js_content);
}

// Créer le header s'il n'existe pas
if (!file_exists("$project_path/header.php")) {
    $header_content = <<<EOT
<?php
session_start();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset(\$page_title) ? \$page_title . ' - ' : ''; ?>TECH.CCNA65</title>
    <link rel="stylesheet" href="/PROJET/assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <header>
        <div class="container">
            <div id="branding">
                <h1><a href="/PROJET/index.php">TECH.<span class="highlight">CCNA65</span></a></h1>
            </div>
            <nav>
                <ul>
                    <li class="<?php echo basename(\$_SERVER['PHP_SELF']) == 'index.php' ? 'current' : ''; ?>">
                        <a href="/PROJET/index.php">Accueil</a>
                    </li>
                    <li class="<?php echo basename(\$_SERVER['PHP_SELF']) == 'tous-les-produits.php' ? 'current' : ''; ?>">
                        <a href="/PROJET/tous-les-produits.php">Produits</a>
                    </li>
                    <li class="<?php echo basename(\$_SERVER['PHP_SELF']) == 'promotions.php' ? 'current' : ''; ?>">
                        <a href="/PROJET/promotions.php">Promotions</a>
                    </li>
                    <li class="<?php echo basename(\$_SERVER['PHP_SELF']) == 'contact.php' ? 'current' : ''; ?>">
                        <a href="/PROJET/contact.php">Contact</a>
                    </li>
                    <li>
                        <a href="/PROJET/panier.php"><i class="fas fa-shopping-cart"></i> Panier</a>
                    </li>
                </ul>
            </nav>
        </div>
    </header>
EOT;
    file_put_contents("$project_path/header.php", $header_content);
}

// Créer le footer s'il n'existe pas
if (!file_exists("$project_path/footer.php")) {
    $footer_content = <<<EOT
    <footer>
        <div class="container">
            <p>TECH.CCNA65 &copy; <?php echo date('Y'); ?></p>
        </div>
    </footer>
    <script src="/PROJET/assets/js/main.js"></script>
</body>
</html>
EOT;
    file_put_contents("$project_path/footer.php", $footer_content);
}

// Créer chaque page manquante
foreach ($pages as $filename => $title) {
    $filepath = "$project_path/$filename";
    if (!file_exists($filepath)) {
        $page_content = <<<EOT
<?php
\$page_title = "$title";
require_once 'header.php';
?>

<div id="main">
    <div class="container">
        <h1>$title</h1>
        <p>Bienvenue sur la page $title. Cette page est en cours de développement.</p>
    </div>
</div>

<?php require_once 'footer.php'; ?>
EOT;
        file_put_contents($filepath, $page_content);
        echo "Page créée : $filename<br>";
    } else {
        echo "La page $filename existe déjà.<br>";
    }
}

// Créer la page d'index si elle n'existe pas
if (!file_exists("$project_path/index.php")) {
    $index_content = <<<EOT
<?php
\$page_title = "Accueil";
require_once 'header.php';
?>

<div id="main">
    <div class="container">
        <h1>Bienvenue sur TECH.CCNA65</h1>
        <p>Découvrez nos produits et promotions exceptionnelles.</p>
    </div>
</div>

<?php require_once 'footer.php'; ?>
EOT;
    file_put_contents("$project_path/index.php", $index_content);
    echo "Page d'accueil créée : index.php<br>";
}

echo "<h2>Génération des pages terminée !</h2>";
echo "<p>Toutes les pages ont été créées avec succès.</p>";
echo '<p><a href="/PROJET/index.php">Accéder à l\'accueil</a></p>';