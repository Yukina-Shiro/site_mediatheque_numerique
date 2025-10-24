const menuToggle = document.getElementById('menu-toggle');
const nav = document.getElementById('nav');
const searchIcon = document.getElementById('search-icon');
const searchBar = document.getElementById('search-bar');

// --- Logique du Menu Hamburger ---
menuToggle.addEventListener('click', () => {
    menuToggle.classList.toggle('active');
    nav.classList.toggle('show');
    document.body.classList.toggle('menu-open'); // masque le reste du contenu
});

// --- Logique de la Barre de Recherche ---
searchIcon.addEventListener('click', () => {
    // Bascule la classe 'show-search' pour afficher/masquer la barre
    searchBar.classList.toggle('show-search'); 
});
