<<<<<<< HEAD
const menuToggle = document.getElementById('menu-toggle');
const nav = document.getElementById('nav');

menuToggle.addEventListener('click', () => {
  menuToggle.classList.toggle('active');
  nav.classList.toggle('show');
  document.body.classList.toggle('menu-open'); // masque le reste du contenu
});
=======
const menuToggle = document.getElementById('menu-toggle');
const nav = document.getElementById('nav');

menuToggle.addEventListener('click', () => {
  menuToggle.classList.toggle('active');
  nav.classList.toggle('show');
  document.body.classList.toggle('menu-open'); // masque le reste du contenu
});
>>>>>>> 39200ed702fe188a3226e7fc913c5082aec11c50
