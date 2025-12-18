<?php
require_once 'header.php';
?>

<div class="page-container">
    <div class="help-container">
        <h1>Centre d'aide</h1>
        
        <div class="help-search">
            <h2>Comment pouvons-nous vous aider ?</h2>
            <div class="search-box">
                <input type="text" placeholder="Décrivez votre problème...">
                <button class="search-btn"><i class="fas fa-search"></i> Rechercher</button>
            </div>
        </div>
        
        <div class="help-categories">
            <h2>Catégories d'aide</h2>
            <div class="categories-grid">
                <a href="#commandes" class="category-card">
                    <div class="category-icon">
                        <i class="fas fa-shopping-bag"></i>
                    </div>
                    <h3>Commandes</h3>
                    <p>Suivi, annulation, modification de commande</p>
                </a>
                
                <a href="#paiement" class="category-card">
                    <div class="category-icon">
                        <i class="fas fa-credit-card"></i>
                    </div>
                    <h3>Paiements</h3>
                    <p>Moyens de paiement, factures, remboursements</p>
                </a>
                
                <a href="#livraison" class="category-card">
                    <div class="category-icon">
                        <i class="fas fa-truck"></i>
                    </div>
                    <h3>Livraison</h3>
                    <p>Frais, délais, suivi de colis</p>
                </a>
                
                <a href="#retours" class="category-card">
                    <div class="category-icon">
                        <i class="fas fa-undo"></i>
                    </div>
                    <h3>Retours et remboursements</h3>
                    <p>Procédure de retour, remboursement</p>
                </a>
                
                <a href="#compte" class="category-card">
                    <div class="category-icon">
                        <i class="fas fa-user"></i>
                    </div>
                    <h3>Mon compte</h3>
                    <p>Connexion, mot de passe, informations personnelles</p>
                </a>
                
                <a href="#vendeur" class="category-card">
                    <div class="category-icon">
                        <i class="fas fa-store"></i>
                    </div>
                    <h3>Vendre sur Amazon</h3>
                    <p>Devenir vendeur, gérer vos ventes</p>
                </a>
            </div>
        </div>
        
        <div class="popular-questions">
            <h2>Questions fréquentes</h2>
            
            <div class="faq-item">
                <button class="faq-question">
                    Comment suivre ma commande ?
                    <i class="fas fa-chevron-down"></i>
                </button>
                <div class="faq-answer">
                    <p>Vous pouvez suivre votre commande dans la section "Mes commandes" de votre compte. Un email de confirmation avec un lien de suivi vous a également été envoyé.</p>
                </div>
            </div>
            
            <div class="faq-item">
                <button class="faq-question">
                    Comment annuler une commande ?
                    <i class="fas fa-chevron-down"></i>
                </button>
                <div class="faq-answer">
                    <p>Pour annuler une commande, rendez-vous dans "Mes commandes", sélectionnez la commande concernée et cliquez sur "Annuler la commande". Notez que cette option n'est disponible que si la commande n'a pas encore été expédiée.</p>
                </div>
            </div>
            
            <div class="faq-item">
                <button class="faq-question">
                    Quels sont les délais de livraison ?
                    <i class="fas fa-chevron-down"></i>
                </button>
                <div class="faq-answer">
                    <p>Les délais de livraison varient en fonction du produit et du mode de livraison choisi. Vous trouverez une estimation du délai sur la page du produit avant de passer commande.</p>
                </div>
            </div>
            
            <div class="faq-item">
                <button class="faq-question">
                    Comment retourner un article ?
                    <i class="fas fa-chevron-down"></i>
                </button>
                <div class="faq-answer">
                    <p>Pour retourner un article, connectez-vous à votre compte, allez dans "Mes commandes", sélectionnez la commande concernée et suivez les instructions pour initier un retour. Un bordereau d'expression prépayé vous sera fourni si le retour est éligible.</p>
                </div>
            </div>
        </div>
        
        <div class="contact-support">
            <h2>Vous n'avez pas trouvé de réponse ?</h2>
            <p>Notre service client est à votre disposition pour toute question supplémentaire.</p>
            <a href="contact.php" class="btn btn-primary">Contacter le service client</a>
        </div>
    </div>
</div>

<style>
.page-container {
    max-width: 1200px;
    margin: 40px auto;
    padding: 0 15px;
}

.help-container {
    background: #fff;
    border-radius: 8px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    padding: 30px;
}

.help-container h1 {
    color: #232f3e;
    margin-bottom: 30px;
    text-align: center;
}

/* Style de la barre de recherche */
.help-search {
    background: #f2f3f3;
    padding: 30px;
    border-radius: 8px;
    margin-bottom: 40px;
    text-align: center;
}

.help-search h2 {
    margin-top: 0;
    color: #232f3e;
    margin-bottom: 20px;
}

.search-box {
    display: flex;
    max-width: 700px;
    margin: 0 auto;
}

.search-box input {
    flex: 1;
    padding: 12px 15px;
    border: 1px solid #ddd;
    border-radius: 4px 0 0 4px;
    font-size: 16px;
}

.search-btn {
    background: #ff9900;
    color: white;
    border: none;
    padding: 0 25px;
    border-radius: 0 4px 4px 0;
    cursor: pointer;
    font-weight: 500;
    display: flex;
    align-items: center;
    gap: 8px;
}

.search-btn:hover {
    background: #e88a00;
}

/* Grille des catégories */
.help-categories {
    margin-bottom: 50px;
}

.help-categories h2 {
    color: #232f3e;
    margin-bottom: 20px;
    font-size: 1.8rem;
}

.categories-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
    gap: 20px;
    margin-top: 20px;
}

.category-card {
    background: #fff;
    border: 1px solid #ddd;
    border-radius: 8px;
    padding: 25px 20px;
    text-decoration: none;
    color: #333;
    transition: transform 0.3s, box-shadow 0.3s;
    display: block;
}

.category-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
}

.category-icon {
    background: #f2f3f3;
    width: 60px;
    height: 60px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-bottom: 15px;
    color: #ff9900;
    font-size: 24px;
}

.category-card h3 {
    margin: 0 0 10px;
    color: #232f3e;
    font-size: 1.2rem;
}

.category-card p {
    margin: 0;
    color: #555;
    font-size: 0.95rem;
    line-height: 1.5;
}

/* FAQ */
.popular-questions {
    margin-bottom: 50px;
}

.popular-questions h2 {
    color: #232f3e;
    margin-bottom: 25px;
    font-size: 1.8rem;
}

.faq-item {
    border: 1px solid #ddd;
    border-radius: 8px;
    margin-bottom: 15px;
    overflow: hidden;
}

.faq-question {
    width: 100%;
    text-align: left;
    padding: 18px 20px;
    background: #fff;
    border: none;
    font-size: 1rem;
    font-weight: 500;
    color: #232f3e;
    cursor: pointer;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.faq-question i {
    transition: transform 0.3s;
}

.faq-question[aria-expanded="true"] i {
    transform: rotate(180deg);
}

.faq-answer {
    padding: 0 20px;
    max-height: 0;
    overflow: hidden;
    transition: max-height 0.3s ease-out, padding 0.3s ease;
    background: #f9f9f9;
}

.faq-answer p {
    padding: 15px 0;
    margin: 0;
    color: #555;
    line-height: 1.6;
}

/* Section contact */
.contact-support {
    background: #f2f3f3;
    padding: 30px;
    border-radius: 8px;
    text-align: center;
}

.contact-support h2 {
    margin-top: 0;
    color: #232f3e;
    margin-bottom: 15px;
}

.contact-support p {
    color: #555;
    margin-bottom: 20px;
}

.btn-primary {
    display: inline-block;
    background: #ff9900;
    color: white;
    text-decoration: none;
    padding: 12px 25px;
    border-radius: 4px;
    font-weight: 500;
    transition: background 0.3s;
    border: none;
    cursor: pointer;
}

.btn-primary:hover {
    background: #e88a00;
    color: white;
}

/* Responsive */
@media (max-width: 768px) {
    .search-box {
        flex-direction: column;
    }
    
    .search-box input {
        border-radius: 4px;
        margin-bottom: 10px;
    }
    
    .search-btn {
        border-radius: 4px;
        justify-content: center;
    }
    
    .categories-grid {
        grid-template-columns: 1fr;
    }
}
</style>

<script>
// Script pour l'accordéon FAQ
document.addEventListener('DOMContentLoaded', function() {
    const faqQuestions = document.querySelectorAll('.faq-question');
    
    faqQuestions.forEach(question => {
        question.addEventListener('click', function() {
            const answer = this.nextElementSibling;
            const isExpanded = this.getAttribute('aria-expanded') === 'true';
            
            // Fermer toutes les autres réponses
            faqQuestions.forEach(q => {
                if (q !== question) {
                    q.setAttribute('aria-expanded', 'false');
                    q.nextElementSibling.style.maxHeight = '0';
                    q.nextElementSibling.style.padding = '0 20px';
                }
            });
            
            // Basculer l'état de la réponse actuelle
            if (!isExpanded) {
                this.setAttribute('aria-expanded', 'true');
                answer.style.maxHeight = answer.scrollHeight + 'px';
                answer.style.padding = '0 20px 15px';
            } else {
                this.setAttribute('aria-expanded', 'false');
                answer.style.maxHeight = '0';
                answer.style.padding = '0 20px';
            }
        });
    });
});
</script>

<?php require_once 'footer.php'; ?>
