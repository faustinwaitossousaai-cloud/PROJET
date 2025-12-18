// Gestion des accordéons du footer sur mobile
document.addEventListener('DOMContentLoaded', function() {
    // Sélectionner tous les titres d'accordéon du footer
    const accordionTitles = document.querySelectorAll('.footer-title[data-accordion="mobile"]');
    
    // Fonction pour basculer l'état d'un accordéon
    function toggleAccordion(title) {
        const content = title.nextElementSibling;
        const isActive = title.classList.contains('active');
        
        // Fermer tous les autres accordéons
        accordionTitles.forEach(item => {
            if (item !== title) {
                item.classList.remove('active');
                item.nextElementSibling.classList.remove('active');
            }
        });
        
        // Basculer l'état de l'accordéon cliqué
        if (!isActive) {
            title.classList.add('active');
            content.classList.add('active');
        } else {
            title.classList.remove('active');
            content.classList.remove('active');
        }
    }
    
    // Ajouter les écouteurs d'événements
    accordionTitles.forEach(title => {
        title.addEventListener('click', function() {
            // Vérifier si on est sur mobile
            if (window.innerWidth <= 768) {
                toggleAccordion(this);
            }
        });
    });
    
    // Gestion du bouton retour en haut
    const backToTopButton = document.getElementById('back-to-top');
    
    if (backToTopButton) {
        window.addEventListener('scroll', function() {
            if (window.pageYOffset > 300) {
                backToTopButton.classList.add('visible');
            } else {
                backToTopButton.classList.remove('visible');
            }
        });
        
        backToTopButton.addEventListener('click', function() {
            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });
        });
    }
    
    // Gestion du formulaire de newsletter
    const newsletterForm = document.getElementById('newsletter-form');
    if (newsletterForm) {
        newsletterForm.addEventListener('submit', function(e) {
            e.preventDefault();
            const email = this.querySelector('input[type="email"]').value;
            const feedback = document.getElementById('newsletter-feedback');
            
            // Ici, vous pouvez ajouter la logique d'envoi du formulaire
            // Par exemple, une requête AJAX vers votre serveur
            
            // Simulation d'envoi réussi
            feedback.textContent = 'Merci pour votre inscription à notre newsletter !';
            feedback.style.color = '#4CAF50';
            this.reset();
            
            // Effacer le message après 5 secondes
            setTimeout(() => {
                feedback.textContent = '';
            }, 5000);
        });
    }
});

// Gestion du défilement fluide pour les ancres
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function(e) {
        e.preventDefault();
        const targetId = this.getAttribute('href');
        if (targetId === '#') return;
        
        const targetElement = document.querySelector(targetId);
        if (targetElement) {
            window.scrollTo({
                top: targetElement.offsetTop - 80, // Ajuster en fonction de la hauteur de votre en-tête
                behavior: 'smooth'
            });
        }
    });
});
