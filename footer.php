<?php
/**
 * Footer du site e-commerce TECH.CCNA- Version Premium
 * 
 * @package TECH.CCNA65
 * @version 2.0
 */

// Récupérer les données dynamiques
$current_year = date('Y');
$academic_year = '2024-2025';
$site_name = "TECH.CCNA65";
$visitor_count = isset($_SESSION['visitor_count']) ? $_SESSION['visitor_count'] : rand(1000, 5000);
$server_time = date('H:i');
?>

    </main><!-- Fin du contenu principal -->
    
    <!-- Footer principal -->
    <footer class="site-footer">
        <!-- Barre de progression de la page -->
        <div class="page-progress">
            <div class="progress-bar" id="page-progress-bar"></div>
        </div>

        <!-- Bannière promotionnelle -->
        <div class="promo-banner">
            <div class="container">
                <div class="promo-content">
                    <span class="promo-badge"><i class="fas fa-bolt"></i> LIMITÉ</span>
                    <span class="promo-text">Livraison GRATUITE sur commandes > 50.000 FCFA</span>
                    <a href="/promotions" class="promo-link">Voir les conditions <i class="fas fa-arrow-right"></i></a>
                </div>
            </div>
        </div>

        <!-- Section newsletter améliorée -->
        <section class="footer-newsletter">
            <div class="container">
                <div class="newsletter-wrapper">
                    <div class="newsletter-content">
                        <div class="newsletter-icon">
                            <i class="fas fa-paper-plane"></i>
                        </div>
                        <div class="newsletter-text">
                            <h3>Ne manquez aucune offre !</h3>
                            <p>Inscrivez-vous à notre newsletter et recevez <strong>10% de réduction</strong> sur votre première commande.</p>
                            <div class="newsletter-stats">
                                <span><i class="fas fa-users"></i> +50,000 abonnés</span>
                                <span><i class="fas fa-envelope-open"></i> Offres exclusives</span>
                            </div>
                        </div>
                        <form class="newsletter-form" id="newsletter-form" method="POST" action="newsletter.php">
                            <div class="form-group">
                                <div class="input-group">
                                    <span class="input-icon"><i class="fas fa-envelope"></i></span>
                                    <input type="email" 
                                           name="email" 
                                           placeholder="Entrez votre email" 
                                           required
                                           class="newsletter-input"
                                           aria-label="Adresse email pour la newsletter">
                                    <button type="submit" class="btn-newsletter">
                                        <span class="btn-text">S'inscrire</span>
                                        <span class="btn-icon"><i class="fas fa-paper-plane"></i></span>
                                    </button>
                                </div>
                                <div class="form-feedback" id="newsletter-feedback"></div>
                            </div>
                            <div class="form-check">
                                <input type="checkbox" id="newsletter-consent" name="consent" required>
                                <label for="newsletter-consent">
                                    J'accepte de recevoir des offres promotionnelles et j'ai lu la 
                                    <a href="/confidentialite">politique de confidentialité</a>
                                </label>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </section>

        <!-- Menu principal du footer -->
        <div class="footer-main">
            <div class="container">
                <div class="footer-layout">
                    <!-- Colonne 1: TECH.CCNA65 Services -->
                    <div class="footer-column">
                        <h4 class="footer-title" data-accordion="mobile">
                            <i class="fas fa-shopping-bag"></i> Faire des achats
                            <span class="accordion-toggle"><i class="fas fa-chevron-down"></i></span>
                        </h4>
                        <ul class="footer-list">
                            <li><a href="catalogue.php"><i class="fas fa-box"></i> Tous les produits</a></li>
                            <li><a href="nouveautes.php"><i class="fas fa-star"></i> Nouveautés</a></li>
                            <li><a href="meilleures-ventes.php"><i class="fas fa-trophy"></i> Meilleures ventes</a></li>
                            <li><a href="promotions.php"><i class="fas fa-tag"></i> Promotions</a></li>
                            <li><a href="flash-sales.php"><i class="fas fa-bolt"></i> Ventes flash</a></li>
                            <li><a href="cadeaux.php"><i class="fas fa-gift"></i> Idées cadeaux</a></li>
                        </ul>
                    </div>

                    <!-- Colonne 2: Mon Compte -->
                    <div class="footer-column">
                        <h4 class="footer-title" data-accordion="mobile">
                            <i class="fas fa-user-circle"></i> Votre Compte
                            <span class="accordion-toggle"><i class="fas fa-chevron-down"></i></span>
                        </h4>
                        <ul class="footer-list">
                            <li><a href="mon-compte.php"><i class="fas fa-user"></i> Mon profil</a></li>
                            <li><a href="commandes.php"><i class="fas fa-clipboard-list"></i> Mes commandes</a></li>
                            <li><a href="wishlist.php"><i class="fas fa-heart"></i> Liste de souhaits</a></li>
                            <li><a href="historique.php"><i class="fas fa-history"></i> Historique</a></li>
                            <li><a href="recommandations.php"><i class="fas fa-lightbulb"></i> Recommandations</a></li>
                            <li><a href="parametres.php"><i class="fas fa-cog"></i> Paramètres</a></li>
                        </ul>
                    </div>

                    <!-- Colonne 3: Aide & Support -->
                    <div class="footer-column">
                        <h4 class="footer-title" data-accordion="mobile">
                            <i class="fas fa-question-circle"></i> Aide & Support
                            <span class="accordion-toggle"><i class="fas fa-chevron-down"></i></span>
                        </h4>
                        <ul class="footer-list">
                            <li><a href="aide.php"><i class="fas fa-life-ring"></i> Centre d'aide</a></li>
                            <li><a href="faq.php"><i class="fas fa-question"></i> FAQ</a></li>
                            <li><a href="contact.php"><i class="fas fa-headset"></i> Contact 24/7</a></li>
                            <li><a href="guide-achat.php"><i class="fas fa-book"></i> Guide d'achat</a></li>
                            <li><a href="retours.php"><i class="fas fa-exchange-alt"></i> Retours faciles</a></li>
                            <li><a href="garantie.php"><i class="fas fa-shield-alt"></i> Garanties</a></li>
                        </ul>
                    </div>

                    <!-- Colonne 4: À propos d'Amazon -->
                    <div class="footer-column">
                        <h4 class="footer-title" data-accordion="mobile">
                            <i class="fas fa-store"></i> À propos
                            <span class="accordion-toggle"><i class="fas fa-chevron-down"></i></span>
                        </h4>
                        <ul class="footer-list">
                            <li><a href="a-propos.php"><i class="fas fa-info-circle"></i> Qui sommes-nous</a></li>
                            <li><a href="carrieres.php"><i class="fas fa-briefcase"></i> Carrières</a></li>
                            <li><a href="presse.php"><i class="fas fa-newspaper"></i> Presse</a></li>
                            <li><a href="blog.php"><i class="fas fa-blog"></i> Blog TECH.CCNA65</a></li>
                            <li><a href="partenaires.php"><i class="fas fa-handshake"></i> Devenir partenaire</a></li>
                            <li><a href="vendeur.php"><i class="fas fa-store-alt"></i> Vendre sur TECH.CCNA65</a></li>
                        </ul>
                    </div>

                    <!-- Colonne 5: Applications mobiles -->
                    <div class="footer-column apps-column">
                        <h4 class="footer-title">
                            <i class="fas fa-mobile-alt"></i> Application Mobile
                        </h4>
                        <div class="mobile-apps">
                            <p>Téléchargez notre application pour une meilleure expérience d'achat.</p>
                            <div class="app-badges">
                                <a href="https://apps.apple.com" class="app-badge" target="_blank">
                                    <img src="C:\xamp2\htdocs\PROJET\google-play-apple-store-logo-icon-button-free-vector.jpg" alt="Télécharger sur l'App Store" loading="lazy">
                                </a>
                                <a href="https://play.google.com" class="app-badge" target="_blank">
                                    <img src="C:\xamp2\htdocs\PROJET\in144pla69fd-play-store-logo-insignias-de-google-play-google.png" alt="Disponible sur Google Play" loading="lazy">
                                </a>
                            </div>
                            <div class="qr-code">
                                <img src="/assets/images/qr-code.svg" alt="QR Code pour application mobile" loading="lazy">
                                <span>Scannez pour télécharger</span>
                            </div>
                        </div>
                    </div>

                    <!-- Colonne 6: Contact & Social -->
                    <div class="footer-column contact-column">
                        <h4 class="footer-title">
                            <i class="fas fa-headphones"></i> Contact & Support
                        </h4>
                        <div class="contact-info">
                            <div class="contact-item">
                                <i class="fas fa-phone-alt"></i>
                                <div>
                                    <strong>Service Client</strong>
                                    <p>+235 65 62 30 40</p>
                                </div>
                            </div>
                            <div class="contact-item">
                                <i class="fas fa-envelope"></i>
                                <div>
                                    <strong>Email</strong>
                                    <p>support@<?php echo strtolower($site_name); ?></p>
                                </div>
                            </div>
                            <div class="contact-item">
                                <i class="fas fa-clock"></i>
                                <div>
                                    <strong>Horaires</strong>
                                    <p>Lun-Dim: 7h-23h</p>
                                </div>
                            </div>
                            <div class="contact-item">
                                <i class="fas fa-map-marker-alt"></i>
                                <div>
                                    <strong>Adresse</strong>
                                    <p>123 Rue du Commerce, Amdjarass</p>
                                </div>
                            </div>
                        </div>
                        
                        <div class="social-section">
                            <h5>Suivez-nous</h5>
                            <div class="social-links">
                                <a href="https://www.facebook.com/faustin.saai" class="social-link facebook" 
                                   target="_blank" rel="noopener noreferrer" aria-label="Facebook">
                                    <i class="fab fa-facebook-f"></i>
                                    <span class="social-tooltip">Facebook</span>
                                </a>
                                <a href="https://twitter.com/Amazon" class="social-link twitter" 
                                   target="_blank" rel="noopener noreferrer" aria-label="Twitter">
                                    <i class="fab fa-twitter"></i>
                                    <span class="social-tooltip">Twitter</span>
                                </a>
                                <a href="https://www.instagram.com/faustinsaai" class="social-link instagram" 
                                   target="_blank" rel="noopener noreferrer" aria-label="Instagram">
                                    <i class="fab fa-instagram"></i>
                                    <span class="social-tooltip">Instagram</span>
                                </a>
                                <a href="https://linkedin.com/company/amazon" class="social-link linkedin" 
                                   target="_blank" rel="noopener noreferrer" aria-label="LinkedIn">
                                    <i class="fab fa-linkedin-in"></i>
                                    <span class="social-tooltip">LinkedIn</span>
                                </a>
                                <a href="https://youtube.com/@sfaustinwaitossou" class="social-link youtube" 
                                   target="_blank" rel="noopener noreferrer" aria-label="YouTube">
                                    <i class="fab fa-youtube"></i>
                                    <span class="social-tooltip">YouTube</span>
                                </a>
                                <a href="https://wa.me/23565623040" class="social-link whatsapp" 
                                   target="_blank" rel="noopener noreferrer" aria-label="WhatsApp">
                                    <i class="fab fa-whatsapp"></i>
                                    <span class="social-tooltip">WhatsApp</span>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Langue et Devise -->
        <div class="footer-locales">
            <div class="container">
                <div class="locales-wrapper">
                    <div class="locale-selector">
                        <i class="fas fa-globe-africa"></i>
                        <select id="language-selector" aria-label="Sélectionner la langue">
                            <option value="fr" selected>Français</option>
                            <option value="en">English</option>
                            <option value="ar">العربية</option>
                        </select>
                    </div>
                    <div class="locale-selector">
                        <i class="fas fa-money-bill-wave"></i>
                        <select id="currency-selector" aria-label="Sélectionner la devise">
                            <option value="XAF" selected>FCFA - Franc CFA</option>
                            <option value="EUR">EUR - Euro</option>
                            <option value="USD">USD - Dollar US</option>
                        </select>
                    </div>
                    <div class="locale-selector">
                        <i class="fas fa-map-marker-alt"></i>
                        <select id="country-selector" aria-label="Sélectionner le pays">
                            <option value="td" selected>Tchad</option>
                            <option value="sn">Sénégal</option>
                            <option value="ci">Côte d'Ivoire</option>
                            <option value="cm">Cameroun</option>
                        </select>
                    </div>
                </div>
            </div>
        </div>

        <!-- Liens légaux -->
        <div class="footer-legal">
            <div class="container">
                <div class="legal-links">
                    <a href="conditions-utilisation.php">Conditions d'utilisation</a>
                    <a href="politique-confidentialite.php">Politique de confidentialité</a>
                    <a href="politique-cookies.php">Politique des cookies</a>
                    <a href="mentions-legales.php">Mentions légales</a>
                    <a href="conditions-vente.php">Conditions de vente</a>
                    <a href="politique-securite.php">Politique de sécurité</a>
                    <a href="/sitemap.xml">Plan du site</a>
                    <a href="/feed/rss">Flux RSS</a>
                </div>
            </div>
        </div>

        <!-- Bas du footer -->
        <div class="footer-bottom">
            <div class="container">
                <div class="footer-bottom-content">
                    <!-- Copyright -->
                    <div class="copyright">
                        <div class="brand-info">
                            <span class="brand-name"><?php echo $site_name; ?></span>
                            <span class="brand-separator">•</span>
                            <span class="brand-slogan">Votre bonheur, notre priorité</span>
                        </div>
                        <p>&copy; <?php echo $current_year; ?> TECH.CCNA65. Tous droits réservés.</p>
                        <p class="project-info">
                            <i class="fas fa-graduation-cap"></i> Projet pédagogique - Année académique <?php echo $academic_year; ?>
                            <br>
                            <i class="fas fa-code"></i> Développé par <strong>Ing. SAAI FAUSTIN</strong>
                        </p>
                    </div>

                    <!-- Méthodes de paiement -->
                    <div class="payment-section">
                        <div class="payment-methods">
                            <p class="payment-title">
                                <i class="fas fa-lock"></i> Paiements 100% sécurisés
                            </p>
                            <div class="payment-icons">
                                <a href="paiement.php" class="payment-icon clickable" title="Payer avec Visa" data-payment="carte_bancaire">
                                    <i class="fab fa-cc-visa"></i>
                                    <span class="payment-tooltip">Visa</span>
                                </a>
                                <a href="paiement.php" class="payment-icon clickable" title="Payer avec Mastercard" data-payment="carte_bancaire">
                                    <i class="fab fa-cc-mastercard"></i>
                                    <span class="payment-tooltip">Mastercard</span>
                                </a>
                                <a href="paiement.php" class="payment-icon clickable" title="Payer avec PayPal" data-payment="paypal">
                                    <i class="fab fa-cc-paypal"></i>
                                    <span class="payment-tooltip">PayPal</span>
                                </a>
                                <a href="paiement.php" class="payment-icon clickable orange-money" title="Payer avec Orange Money" data-payment="orange_money">
                                    <i class="fas fa-mobile-alt"></i>
                                    <span class="payment-tooltip">Orange Money</span>
                                </a>
                                <a href="paiement.php" class="payment-icon clickable mtn-money" title="Payer avec MTN Mobile Money" data-payment="mtn_money">
                                    <i class="fas fa-money-bill-wave"></i>
                                    <span class="payment-tooltip">MTN Mobile Money</span>
                                </a>
                                <a href="paiement.php" class="payment-icon clickable airtel-money" title="Payer avec Airtel Money" data-payment="airtel_money">
                                    <i class="fas fa-wallet"></i>
                                    <span class="payment-tooltip">Airtel Money</span>
                                </a>
                            </div>
                            <p class="payment-info">
                                <small>Cliquez sur un mode de paiement pour commencer vos achats</small>
                            </p>
                        </div>
                    </div>

                    <!-- Certifications et badges -->
                    <div class="certifications-section">
                        <div class="certifications">
                            <div class="cert-badge">
                                <div class="cert-icon">
                                    <i class="fas fa-shield-check"></i>
                                </div>
                                <div class="cert-info">
                                    <strong>Paiement sécurisé</strong>
                                    <span>SSL 256-bit</span>
                                </div>
                            </div>
                            <div class="cert-badge">
                                <div class="cert-icon">
                                    <i class="fas fa-shipping-fast"></i>
                                </div>
                                <div class="cert-info">
                                    <strong>Livraison rapide</strong>
                                    <span>24-48h à Amdjarass</span>
                                </div>
                            </div>
                            <div class="cert-badge">
                                <div class="cert-icon">
                                    <i class="fas fa-undo-alt"></i>
                                </div>
                                <div class="cert-info">
                                    <strong>Retours faciles</strong>
                                    <span>30 jours satisfait/remboursé</span>
                                </div>
                            </div>
                            <div class="cert-badge">
                                <div class="cert-icon">
                                    <i class="fas fa-headset"></i>
                                </div>
                                <div class="cert-info">
                                    <strong>Support 24/7</strong>
                                    <span>Service client disponible</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Stats du site -->
                <div class="site-stats">
                    <div class="stat-item">
                        <i class="fas fa-users"></i>
                        <span><?php echo number_format($visitor_count); ?> visiteurs aujourd'hui</span>
                    </div>
                    <div class="stat-item">
                        <i class="fas fa-shopping-cart"></i>
                        <span>+10,000 commandes traitées</span>
                    </div>
                    <div class="stat-item">
                        <i class="fas fa-star"></i>
                        <span>4.8/5 satisfaction client</span>
                    </div>
                    <div class="stat-item">
                        <i class="fas fa-clock"></i>
                        <span id="server-time">Heure serveur: <?php echo $server_time; ?></span>
                    </div>
                </div>
            </div>
        </div>
    </footer>

    <!-- Back to top button amélioré -->
    <button id="back-to-top" class="back-to-top" aria-label="Retour en haut de la page">
        <div class="back-to-top-content">
            <i class="fas fa-chevron-up"></i>
            <span class="back-to-top-text">Haut de page</span>
        </div>
        <div class="progress-circle" id="scroll-progress">
            <svg width="60" height="60">
                <circle class="progress-circle-bg" cx="30" cy="30" r="28"></circle>
                <circle class="progress-circle-bar" cx="30" cy="30" r="28"></circle>
            </svg>
        </div>
    </button>

    

    <!-- Scripts JavaScript -->
    <script src="/assets/js/vendor/jquery.min.js"></script>
    <script src="/assets/js/vendor/gsap.min.js"></script>
    <script src="/assets/js/main.min.js"></script>
    <script src="/assets/js/footer-interactions.min.js"></script>
    <script src="/assets/js/newsletter.min.js"></script>
    
    <!-- Google Analytics -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=G-XXXXXXXXXX"></script>
    <script>
        window.dataLayer = window.dataLayer || [];
        function gtag(){dataLayer.push(arguments);}
        gtag('js', new Date());
        gtag('config', 'G-XXXXXXXXXX', {
            'anonymize_ip': true,
            'allow_google_signals': false
        });
    </script>

    <!-- Hotjar Tracking Code -->
    <script>
        (function(h,o,t,j,a,r){
            h.hj=h.hj||function(){(h.hj.q=h.hj.q||[]).push(arguments)};
            h._hjSettings={hjid:0000000,hjsv:6};
            a=o.getElementsByTagName('head')[0];
            r=o.createElement('script');r.async=1;
            r.src=t+h._hjSettings.hjid+j+h._hjSettings.hjsv;
            a.appendChild(r);
        })(window,document,'https://static.hotjar.com/c/hotjar-','.js?sv=');
    </script>

    <!-- Facebook Pixel Code -->
    <script>
        !function(f,b,e,v,n,t,s)
        {if(f.fbq)return;n=f.fbq=function(){n.callMethod?
        n.callMethod.apply(n,arguments):n.queue.push(arguments)};
        if(!f._fbq)f._fbq=n;n.push=n;n.loaded=!0;n.version='2.0';
        n.queue=[];t=b.createElement(e);t.async=!0;
        t.src=v;s=b.getElementsByTagName(e)[0];
        s.parentNode.insertBefore(t,s)}(window, document,'script',
        'https://connect.facebook.net/en_US/fbevents.js');
        fbq('init', 'FB_PIXEL_ID');
        fbq('track', 'PageView');
    </script>

    <!-- Trustpilot Widget -->
    <script type="text/javascript" src="https://widget.trustpilot.com/bootstrap/v5/tp.widget.bootstrap.min.js" async></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="assets/js/main.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="assets/js/main.js"></script>
</body>
</html>