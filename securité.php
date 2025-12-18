<?php
// politique-securite.php
$title = "Politique de Sécurité - Amazon";
require_once 'header.php';
?>

<div class="legal-page">
    <div class="container">
        <nav class="breadcrumb">
            <a href="index.php">Accueil</a> &gt;
            <span>Politique de Sécurité</span>
        </nav>

        <div class="page-header">
            <h1>Politique de Sécurité</h1>
            <p class="last-updated">Dernière mise à jour : <?php echo date('d/m/Y'); ?></p>
        </div>

        <div class="legal-content">
            <section class="legal-section">
                <h2><i class="fas fa-shield-alt"></i> 1. Introduction</h2>
                <p>Notre engagement envers la sécurité de vos données est primordial. Cette politique de sécurité décrit les mesures que nous mettons en œuvre pour protéger vos informations personnelles et assurer la sécurité de vos transactions sur notre plateforme.</p>
            </section>

            <section class="legal-section">
                <h2><i class="fas fa-lock"></i> 2. Sécurité des Paiements</h2>
                <div class="security-features">
                    <div class="feature">
                        <i class="fas fa-credit-card"></i>
                        <h3>Cryptage SSL/TLS</h3>
                        <p>Toutes les transactions sont cryptées avec une technologie SSL 256 bits, le standard le plus élevé dans l'industrie.</p>
                    </div>
                    <div class="feature">
                        <i class="fas fa-fingerprint"></i>
                        <h3>Authentification 3D Secure</h3>
                        <p>Protection supplémentaire avec vérification par SMS ou application bancaire pour chaque transaction.</p>
                    </div>
                    <div class="feature">
                        <i class="fas fa-shield-check"></i>
                        <h3>Certification PCI DSS</h3>
                        <p>Notre plateforme est certifiée PCI DSS niveau 1, garantissant le plus haut niveau de sécurité pour les données de paiement.</p>
                    </div>
                </div>
            </section>

            <section class="legal-section">
                <h2><i class="fas fa-database"></i> 3. Protection des Données</h2>
                <h3>3.1 Stockage sécurisé</h3>
                <ul>
                    <li>Les données sont stockées sur des serveurs sécurisés avec chiffrement AES-256</li>
                    <li>Sauvegardes quotidiennes avec réplication sur plusieurs sites géographiques</li>
                    <li>Accès strictement contrôlé et surveillé 24/7</li>
                </ul>

                <h3>3.2 Protection contre les intrusions</h3>
                <ul>
                    <li>Systèmes de détection et prévention d'intrusions (IDS/IPS)</li>
                    <li>Pare-feu de nouvelle génération (NGFW)</li>
                    <li>Surveillance continue des activités suspectes</li>
                    <li>Tests de pénétration réguliers par des experts indépendants</li>
                </ul>
            </section>

            <section class="legal-section">
                <h2><i class="fas fa-user-shield"></i> 4. Sécurité du Compte</h2>
                <h3>4.1 Authentification forte</h3>
                <ul>
                    <li>Mots de passe obligatoirement complexes (minimum 8 caractères avec majuscules, minuscules, chiffres et symboles)</li>
                    <li>Authentification à deux facteurs (2FA) disponible</li>
                    <li>Vérification par email pour les nouvelles connexions</li>
                    <li>Limitation des tentatives de connexion</li>
                </ul>

                <h3>4.2 Surveillance des activités</h3>
                <ul>
                    <li>Alertes par email pour les activités suspectes</li>
                    <li>Historique des connexions consultable</li>
                    <li>Déconnexion automatique après inactivité</li>
                </ul>
            </section>

            <section class="legal-section">
                <h2><i class="fas fa-shopping-cart"></i> 5. Sécurité des Transactions</h2>
                <h3>5.1 Paiements sécurisés</h3>
                <p>Nous ne stockons jamais vos coordonnées bancaires. Les informations de paiement sont transmises directement à nos partenaires bancaires certifiés.</p>

                <h3>5.2 Garantie contre la fraude</h3>
                <p>Toutes les transactions sont couvertes par notre garantie anti-fraude. En cas de transaction non autorisée, nous vous remboursons intégralement.</p>

                <div class="guarantee-box">
                    <i class="fas fa-hand-holding-usd"></i>
                    <div>
                        <h4>Garantie Sécurité Amazon</h4>
                        <p>Vous ne payez jamais pour des achats non autorisés effectués sur votre compte.</p>
                    </div>
                </div>
            </section>

            <section class="legal-section">
                <h2><i class="fas fa-mobile-alt"></i> 6. Sécurité Mobile</h2>
                <ul>
                    <li>Applications mobiles cryptées et sécurisées</li>
                    <li>Biométrie (empreinte digitale, reconnaissance faciale) supportée</li>
                    <li>Fonctionnalité de verrouillage à distance</li>
                    <li>Mises à jour de sécurité automatiques</li>
                </ul>
            </section>

            <section class="legal-section">
                <h2><i class="fas fa-user-secret"></i> 7. Protection de la Vie Privée</h2>
                <p>Nous respectons votre vie privée et protégeons vos données personnelles conformément au RGPD et aux lois locales.</p>
                
                <h3>7.1 Transparence</h3>
                <ul>
                    <li>Vous contrôlez vos données personnelles</li>
                    <li>Accès à toutes vos informations collectées</li>
                    <li>Droit à l'oubli et à la suppression des données</li>
                </ul>

                <h3>7.2 Confidentialité</h3>
                <ul>
                    <li>Nous ne vendons jamais vos données personnelles</li>
                    <li>Les données sont anonymisées pour les analyses</li>
                    <li>Accès strictement limité aux employés nécessitant ces informations</li>
                </ul>
            </section>

            <section class="legal-section">
                <h2><i class="fas fa-exclamation-triangle"></i> 8. Signaler un Problème de Sécurité</h2>
                <p>Si vous suspectez une activité suspecte ou avez des préoccupations concernant la sécurité :</p>
                
                <div class="contact-security">
                    <div class="contact-method">
                        <i class="fas fa-envelope"></i>
                        <h4>Email de sécurité</h4>
                        <p>security@amazon-sn.com</p>
                    </div>
                    <div class="contact-method">
                        <i class="fas fa-phone"></i>
                        <h4>Téléphone dédié</h4>
                        <p>+235 65 62 30 40 (option 2)</p>
                    </div>
                    <div class="contact-method">
                        <i class="fas fa-bug"></i>
                        <h4>Signalement de vulnérabilité</h4>
                        <p>report@security.amazon-sn.com</p>
                    </div>
                </div>

                <div class="alert alert-warning">
                    <i class="fas fa-lightbulb"></i>
                    <p><strong>Conseil de sécurité :</strong> Ne partagez jamais vos identifiants de connexion. Amazon ne vous demandera jamais votre mot de passe par email ou téléphone.</p>
                </div>
            </section>

            <section class="legal-section">
                <h2><i class="fas fa-history"></i> 9. Mises à Jour et Conformité</h2>
                <ul>
                    <li>Mises à jour régulières des systèmes de sécurité</li>
                    <li>Audits de sécurité trimestriels</li>
                    <li>Conformité RGPD (Règlement Général sur la Protection des Données)</li>
                    <li>Respect des standards internationaux de sécurité</li>
                </ul>
            </section>

            <section class="legal-section">
                <h2><i class="fas fa-question-circle"></i> 10. Questions Fréquentes</h2>
                
                <div class="faq-item">
                    <h4>Comment puis-je améliorer la sécurité de mon compte ?</h4>
                    <p>Activez l'authentification à deux facteurs, utilisez un mot de passe unique et complexe, vérifiez régulièrement votre historique de connexion.</p>
                </div>

                <div class="faq-item">
                    <h4>Que faire si je pense que mon compte a été compromis ?</h4>
                    <p>Changez immédiatement votre mot de passe, contactez notre service de sécurité et vérifiez vos transactions récentes.</p>
                </div>

                <div class="faq-item">
                    <h4>Comment Amazon protège-t-il mes données de paiement ?</h4>
                    <p>Nous utilisons le cryptage de bout en bout et ne stockons jamais vos numéros de carte bancaire sur nos serveurs.</p>
                </div>
            </section>
        </div>

        <div class="legal-footer">
            <p>Cette politique de sécurité est régulièrement mise à jour pour refléter les meilleures pratiques de l'industrie et les exigences réglementaires.</p>
            <p>Pour toute question concernant cette politique, veuillez contacter notre responsable de la sécurité à <strong>security@amazon-sn.com</strong></p>
        </div>
    </div>
</div>

<?php require_once 'footer.php'; ?>