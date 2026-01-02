const searchToggle = document.querySelector('.search-toggle-container');
const searchHeader = document.querySelector('.search-header');
const overlay = document.getElementById('searchOverlay');

if (searchToggle && searchHeader && overlay) {

  searchToggle.addEventListener('click', () => {
    searchHeader.classList.toggle('show-search');
    overlay.classList.toggle('active');
  });

  overlay.addEventListener('click', () => {
    searchHeader.classList.remove('show-search');
    overlay.classList.remove('active');
  });
}
