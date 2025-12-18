<?php
// header.php
require_once 'config.php';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Amazon - Faites vos achats chez nous!</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="icon" type="image/x-icon" href="images/favicon.ico">
</head>
<body>
    <!-- Barre supérieure (bannière) -->
    <div class="top-bar">
        <div class="container">
            <p>Livraison gratuite sur les commandes de plus de 50€</p>
        </div>
    </div>

    <header class="main-header">
        <div class="container">
            <!-- Logo TECH.CCNA65 avec image -->
            <a href="index.php" class="logo">
                <img src="images/logo_amazon.jpg" alt="Amazon Logo" class="logo-image">
                <span class="logo-text">@WAITOSSOU</span>
            </a>

            <!-- Barre de recherche -->
            <div class="search-bar">
                <div class="search-category">
                    <select id="search-category">
                        <option value="all">Toutes les catégories</option>
                        <option value="electronics">Électronique</option>
                        <option value="books">Livres</option>
                        <option value="home">Maison</option>
                        <option value="fashion">Mode</option>
                    </select>
                </div>
                <input type="text" placeholder="Rechercher sur Amazon..." class="search-input">
                <button class="search-btn">
                    <i class="fas fa-search"></i>
                </button>
            </div>

            <!-- Compte utilisateur -->
            <div class="user-account">
                <a href="compte.php" class="account-link">
                    <div class="account-icon">
                        <i class="fas fa-user"></i>
                    </div>
                    <div class="account-text">
                        <span class="account-greeting">Bonjour</span>
                        <span class="account-name">
                            <?php echo estConnecte() ? htmlspecialchars($_SESSION['prenom']) : 'Identifiez-vous'; ?>
                        </span>
                    </div>
                </a>
            </div>

            <!-- Commandes -->
            <div class="orders">
                <a href="commandes.php" class="orders-link">
                    <div class="orders-icon">
                        <i class="fas fa-box"></i>
                    </div>
                    <div class="orders-text">
                        <span>Commandes</span>
                    </div>
                </a>
            </div>

            <!-- Panier -->
            <div class="cart">
                <a href="panier.php" class="cart-link">
                    <div class="cart-icon">
                        <i class="fas fa-shopping-cart"></i>
                        <?php 
                        $nombre_articles = isset($_SESSION['panier']) ? count($_SESSION['panier']) : 0;
                        if ($nombre_articles > 0): ?>
                            <span class="cart-count"><?php echo $nombre_articles; ?></span>
                        <?php endif; ?>
                    </div>
                    <div class="cart-text">
                        <span>Panier</span>
                    </div>
                </a>
            </div>
        </div>

        <!-- Navigation principale -->
        <nav class="main-nav">
            <div class="container">
                <ul class="nav-menu">
                    <li class="nav-item">
                        <a href="index.php" class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'index.php' ? 'active' : ''; ?>">
                            <i class="fas fa-home"></i> Accueil
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="catalogue.php" class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'catalogue.php' ? 'active' : ''; ?>">
                            <i class="fas fa-list"></i> Catalogue
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="promotions.php" class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'promotions.php' ? 'active' : ''; ?>">
                            <i class="fas fa-tag"></i> Promotions
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="nouveautes.php" class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'nouveautes.php' ? 'active' : ''; ?>">
                            <i class="fas fa-star"></i> Nouveautés
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="vendeur.php" class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'vendeur.php' ? 'active' : ''; ?>">
                            <i class="fas fa-store"></i> Vendre
                        </a>
                    </li>
                    <li class="nav-item dropdown">
                        <a href="#" class="nav-link dropdown-toggle">
                            <i class="fas fa-bars"></i> Menu
                        </a>
                        <div class="dropdown-menu">
                            <a href="contact.php"><i class="fas fa-envelope"></i> Contact</a>
                            <a href="aide.php"><i class="fas fa-question-circle"></i> Aide</a>
                            <a href="conditions.php"><i class="fas fa-file-contract"></i> Conditions</a>
                            <?php if (estConnecte()): ?>
                                <a href="deconnexion.php"><i class="fas fa-sign-out-alt"></i> Déconnexion</a>
                            <?php else: ?>
                                <a href="connexion.php"><i class="fas fa-sign-in-alt"></i> Connexion</a>
                            <?php endif; ?>
                        </div>
                    </li>
                </ul>
            </div>
        </nav>
    </header>
    
    <!-- Bannière promotionnelle -->
    <div class="promo-banner">
        <div class="container">
            <div class="banner-content">
                <h2>Jusqu'à -60% et bons plans</h2>
                <p>Préparez votre panier pour les soldes d'hiver!</p>
                <a href="promotions.php" class="banner-btn">Voir les offres</a>
            </div>
        </div>
    </div>
    
    <main class="container">