// ===============================
// SCROLL HORIZONTAL POUR CARDS
// ===============================

document.addEventListener('DOMContentLoaded', () => {
  
  // Sélectionner tous les boutons de scroll
  const scrollButtons = document.querySelectorAll('.scroll-btn');

  scrollButtons.forEach(button => {
    button.addEventListener('click', function() {
      // Récupérer l'ID du container cible
      const targetId = this.getAttribute('data-target');
      const container = document.getElementById(targetId);

      if (!container) {
        console.error(`Container ${targetId} non trouvé`);
        return;
      }

      // Détecter la direction (left ou right)
      const isLeft = this.classList.contains('left');
      
      // Calculer la distance de scroll (1.5 cartes à la fois)
      const cardWidth = 350; // Largeur d'une carte
      const gap = 32; // Gap entre les cartes (2rem = 32px)
      const scrollDistance = (cardWidth + gap) * 1.5;

      // Scroller
      if (isLeft) {
        container.scrollBy({
          left: -scrollDistance,
          behavior: 'smooth'
        });
      } else {
        container.scrollBy({
          left: scrollDistance,
          behavior: 'smooth'
        });
      }

      // Animation du bouton
      this.style.transform = 'scale(0.9)';
      setTimeout(() => {
        this.style.transform = '';
      }, 150);
    });
  });

  // Cacher les boutons si pas besoin de scroll
  function updateScrollButtons() {
    const containers = document.querySelectorAll('.cards-container');
    
    containers.forEach(container => {
      const scrollWrapper = container.closest('.scroll-wrapper');
      if (!scrollWrapper) return;

      const leftBtn = scrollWrapper.querySelector('.scroll-btn.left');
      const rightBtn = scrollWrapper.querySelector('.scroll-btn.right');

      // Vérifier si le contenu dépasse
      const hasOverflow = container.scrollWidth > container.clientWidth;

      if (hasOverflow) {
        if (leftBtn) leftBtn.style.display = 'flex';
        if (rightBtn) rightBtn.style.display = 'flex';
      } else {
        if (leftBtn) leftBtn.style.display = 'none';
        if (rightBtn) rightBtn.style.display = 'none';
      }

      // Gérer la visibilité des boutons selon la position du scroll
      container.addEventListener('scroll', () => {
        if (leftBtn) {
          leftBtn.style.opacity = container.scrollLeft <= 0 ? '0.3' : '1';
          leftBtn.style.pointerEvents = container.scrollLeft <= 0 ? 'none' : 'auto';
        }

        if (rightBtn) {
          const isAtEnd = container.scrollLeft + container.clientWidth >= container.scrollWidth - 10;
          rightBtn.style.opacity = isAtEnd ? '0.3' : '1';
          rightBtn.style.pointerEvents = isAtEnd ? 'none' : 'auto';
        }
      });

      // Trigger initial pour définir l'état des boutons
      container.dispatchEvent(new Event('scroll'));
    });
  }

  // Appeler au chargement
  updateScrollButtons();

  // Recalculer si la fenêtre est redimensionnée
  window.addEventListener('resize', updateScrollButtons);

  // Support du swipe tactile pour mobile
  const containers = document.querySelectorAll('.cards-container');
  
  containers.forEach(container => {
    let startX = 0;
    let scrollLeft = 0;
    let isDown = false;

    container.addEventListener('mousedown', (e) => {
      isDown = true;
      container.style.cursor = 'grabbing';
      startX = e.pageX - container.offsetLeft;
      scrollLeft = container.scrollLeft;
    });

    container.addEventListener('mouseleave', () => {
      isDown = false;
      container.style.cursor = 'grab';
    });

    container.addEventListener('mouseup', () => {
      isDown = false;
      container.style.cursor = 'grab';
    });

    container.addEventListener('mousemove', (e) => {
      if (!isDown) return;
      e.preventDefault();
      const x = e.pageX - container.offsetLeft;
      const walk = (x - startX) * 2; // Vitesse du scroll
      container.scrollLeft = scrollLeft - walk;
    });

    // Style du curseur
    container.style.cursor = 'grab';
  });

  console.log('✅ Script de scroll horizontal chargé');
});